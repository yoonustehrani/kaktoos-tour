<?php

namespace App\Filament\Resources\Tours\Resources\TourDates\Pages;

use App\Enums\Currency;
use App\Enums\RoomType;
use App\Filament\Resources\Tours\Resources\Packages\PackageResource;
use App\Filament\Resources\Tours\Resources\TourDates\TourDateResource;
use App\Models\Package;
use App\Models\Tour;
use App\Models\TourDate;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Support\RawJs;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Override;

class TourDatePricing extends Page
{
    use InteractsWithRecord, InteractsWithForms, InteractsWithFormActions;

    protected static string $resource = TourDateResource::class;

    protected string $view = 'filament.resources.tours.resources.tour-dates.pages.tour-date-pricing';

    public array $data = [];

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
        $data = $this->data;
        $this->record->load('pricings');
        $this->parentRecord->load('packages.hotels');
        $data['packages'] = $this->parentRecord->packages->keyBy('id')->map(fn() => ['enabled' => false, 'prices' => []])->toArray();
        foreach ($this->record->pricings->groupBy('package_id') as $key => $prices) {
            $data['packages'][(int)$key] = ['enabled' => true, 'prices' => $prices->toArray()];
        }
        $this->data = $data;
    }

    public function form(Schema $schema): Schema
    {
        $tour = $this->parentRecord;

        return $schema
            ->statePath('data')
            ->schema([
                Section::make('قیمت گذاری')
                    ->icon(Heroicon::CurrencyDollar)
                    ->headerActions([
                        fn(Get $get, Set $set) => Action::make('copy-from-date')
                            ->label('کپی از تاریخ دیگر')
                            ->icon(Heroicon::ClipboardDocument)
                            ->modal()
                            ->schema([
                                Select::make('target_date')
                                    ->required()
                                    ->label('از کدام تاریخ کپی شود؟')
                                    ->options(function ($livewire) {
                                        $tour = $livewire->getParentRecord();
                                        return $tour->dates()->where('id', '<>', $this->record->getKey())->pluck('start_date', 'id')->map(fn($x) => jalali($x)->format('Y/m/d'));
                                    })
                            ])
                            ->modalHeading('کپی کردن مسیر سفر از تاریخ دیگر این تور')
                            ->action(function($data) use ($set) {
                                $date = TourDate::with('pricings')->findOrFail($data['target_date']);
                                $set('packages', $date->pricings->groupBy('package_id')->map(fn($prices) => ['enabled' => true, 'prices' => $prices->toArray()])->toArray());  
                            })
                    ])
                    ->schema($tour->packages->map(function(Package $package) use ($tour) {
                        $key = 'packages.' . $package->getKey();
                        $label = 'پکیج ' . ($package->title ?: $package->order);
                        if ($package->hotels->count()) {
                            $label .= '- اقامت: ' . $package->hotels->map(fn($x) => ($x->name_fa ?: $x->name))->implode('،');
                        }
                        return Section::make($label)
                            ->icon('fas-box')
                            ->headerActions([
                                Action::make("view-package-$key")
                                    ->url(PackageResource::getUrl('edit', ['tour' => $tour->getKey(), 'record' => $package->getKey()]))
                                    ->label('مشاهده پکیج')
                                    ->icon(Heroicon::Eye)
                                    ->color('gray')
                            ])
                            ->schema([
                                Toggle::make("$key.enabled")
                                    ->label('فعال')
                                    ->reactive()
                                    ->afterStateUpdated(function($state, Set $set) use($key) {
                                        if (!$state) {
                                            $set("$key.prices", null);
                                        }
                                    }),
                                Repeater::make("$key.prices")
                                    ->minItems(1)
                                    ->label('قیمت ها')
                                    ->visible(fn(Get $get) => !!$get("$key.enabled"))
                                    ->columns(3)
                                    ->schema([
                                        Select::make('room_type')
                                            ->label('نوع')
                                            ->options(RoomType::class)
                                            ->required(),
                                        TextInput::make('price')
                                            ->numeric()
                                            ->label('قیمت')
                                            ->mask(RawJs::make('$money($input)'))
                                            ->stripCharacters(',')
                                            ->prefix(fn(Get $get) => $get('currency')?->getLabel())
                                            ->extraAttributes(['dir' => 'ltr'])
                                            ->required(),
                                        Select::make('currency')
                                            ->label('ارز')
                                            ->options(Currency::class)
                                            ->default(Currency::IRT)
                                            ->reactive()
                                            ->required(),
                                    ])
                            ]);
                    })->toArray())->columns(1),
                Action::make('save')
                    ->label('ذخیره')
                    ->submit(null)
                    ->action('save')
        ]);
    }

    public function save()
    {
        $this->validate();
        $data = array_filter($this->form->getState()['packages'], fn($x) => $x['enabled'] && count($x['prices']) > 0);
        $pricings = [];
        foreach ($data as $packageId => $x) {
            foreach ($x['prices'] as $p) {
                $pricings[] = array_merge($p, ['package_id' => $packageId]);
            }
        }
        try {
            DB::beginTransaction();
            $this->record->pricings()->delete();
            $this->record->pricings()->createMany($pricings);
            $this->record->updateMinAdultPrice();
            DB::commit();
            Notification::make()
                ->success()
                ->title('ذخیره شد')
                ->send();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    #[Override]
    public function getTitle(): string|Htmlable
    {
        return 'قیمت‌گذاری ' . $this->getParentRecordTitle() . ' تاریخ ' .  $this->getRecordTitle();
    }
}
