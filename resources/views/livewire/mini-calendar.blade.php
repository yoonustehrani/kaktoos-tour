<div>
    <div class="max-w-sm w-full shadow-lg">
        <div class="md:p-8 p-5 dark:bg-gray-800 bg-white rounded-md">
            <div class="px-4 flex items-center justify-between">
                <span tabindex="0"
                    class="focus:outline-hidden text-base font-bold dark:text-gray-100 text-gray-800">{{ $this->getMonthName() }}</span>
                <div class="flex flex-row-reverse items-center">
                    <button aria-label="calendar backward"
                        wire:click='nextMonth'
                        class="focus:text-gray-400 hover:text-gray-400 text-gray-800 dark:text-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chevron-left"
                            width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <polyline points="15 6 9 12 15 18" />
                        </svg>
                    </button>
                    <button aria-label="calendar forward"
                        wire:click='prevMonth'
                        class="focus:text-gray-400 hover:text-gray-400 ml-3 text-gray-800 dark:text-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler  icon-tabler-chevron-right"
                            width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <polyline points="9 6 15 12 9 18" />
                        </svg>
                    </button>

                </div>
            </div>
            <div class="flex items-center justify-between pt-12 overflow-x-auto text-sm">
                <table class="w-full table-fixed">
                    <thead>
                        <tr>
                            @foreach ($weekdays as $name => $short_name)
                                <th class="pb-3">
                                    <div class="w-full flex justify-center">
                                        <p class="font-medium text-center text-gray-800 dark:text-gray-100">
                                            {{-- <span class="hidden md:block">@lang($name)</span> --}}
                                            <span>@lang($short_name)</span>
                                        </p>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($calendar as $week)
                            <tr>
                                @foreach ($week as $day)
                                    <td class="py-3">
                                        @if ($day['isCurrentMonth'])
                                            <div @class(["h-8 flex items-center justify-center w-full pb-2", 'border-b border-purple-500' => $day['isToday']])>
                                                <p wire:click='pickDate("{{ $day["date_string"] }}")' @class([
                                                    'rounded-full bg-sky-500' => $day['date_string'] === $selectedDate,
                                                    "cursor-pointer text-gray-500 dark:text-gray-100 size-8 flex items-center justify-center"
                                                ])>
                                                    {{ $gregorian ? $day['date']->day : $day['date']->getDay() }}
                                                </p>
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>