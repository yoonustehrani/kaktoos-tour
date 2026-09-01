<main class="w-full h-full">
    <section class="w-full h-full flex">
        <x-sidebar :tour='$tour'>
            <div class="absolute top-3 left-3 flex gap-2">
                <a class="p-2 rounded-md shadow-sm text-gray-200 bg-gray-900"
                    href="{{ route('tours.edit', ['tour' => $tour->id, 'section' => 'initial-data']) }}"
                    wire:navigate><i class="block size-4 fi fi-rs-pencil"></i></a>
            </div>
        </x-sidebar>
        <div class="w-full h-full flex-grow bg-gray-100 duration-300 p-5">
            @foreach ($journeys as $journey)
                <div wire:key='{{ $loop->index }}' class="flex flex-wrap lg:flex-col justify-between lg:gap-4 w-full">
                    <div @class(['lg:hidden' => $loop->index > 0, 'flex gap-3 lg:items-center'])>
                        <span><i class="ml-2 mr-1 fi fi-rs-marker"></i>{{ $journey['origin_location']['name_fa'] }}</span>
                    </div>
                    <div class="w-full order-last lg:order-none self-stretch flex flex-col lg:flex-row items-center">
                        <div class={`p-2 -my-4 lg:-mx-3 flex items-center justify-center rounded-full z-20 border-black/10 bg-beige ${course.transportation_type == 'A' ? 'border-t rotate-180 lg:border-t-0 lg:border-b lg:rotate-90' : 'border-b lg:border-b-0 lg:border-l'}`}>
                            <i class="w-8 h-8 flex items-center justify-center rounded-full bg-vanilla fi fi-rs-plane-alt"></i>
                        </div>
                        <div class="w-full h-fit pb-2 pt-6 px-3 lg:py-2 lg:px-6 bg-white border border-black/10 shadow-md rounded-lg grid grid-cols-3 place-content-center place-items-center gap-y-4 lg:flex lg:flex-row items-center justify-between">
                            <div class="flex items-center gap-3 text-xs w-24">
                                <span><i class="text-xl fi fi-rs-tower-control"></i></span>
                                <div>
                                    <span class="font-bold">{course.departure.code}</span>
                                    <br />
                                    <span>{course.departure.name_fa || course.departure.name}</span>
                                </div>
                            </div>
                            <div class="px-6 text-2xl">
                                <span class="h-8 fi fi-rs-arrow-left"></span>
                            </div>
                            <div class="flex items-center gap-3 text-xs w-24">
                                <span><i class="text-xl fi fi-rs-tower-control"></i></span>
                                <div>
                                    <span class="font-bold">{course.arrival.code}</span>
                                    <br />
                                    <span>{course.arrival.name_fa || course.arrival.name}</span>
                                </div>
                            </div>
                            <div class="flex flex-col items-center text-xs gap-2 h-auto col-span-full pb-5 lg:p-0">
                                <img class="p-1 bg-antiFlashWhite/50 rounded-full" src={`${process.env.NEXT_PUBLIC_API_URL}/storage/${course.transportation_firm.logo}`} alt="airline logo" height={45} width={45}/>
                                <span>{course.transportation_firm.name_fa || course.transportation_firm.name}</span>
                            </div>
                            <div class="flex flex-col items-center gap-3">
                                <span class="font-semibold text-sm hidden">ECONOMY</span>
                                <div class="flex items-center gap-2 text-3xl">
                                    <i class="fi fi-rs-luggage-cart h-6"></i>
                                    <div class="text-sm flex flex-col items-center gap-1">
                                        <span>بار مجاز</span>
                                        <span>{course.baggage}Kg</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 text-3xl">
                                <i class="fi fi-rs-clock h-6"></i>
                                <div class="text-sm flex flex-col items-center gap-1">
                                    <span>ساعت پرواز</span>
                                    <span>{course.departure_time}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 text-3xl">
                                <i class="fi fi-rs-duration h-6"></i>
                                <div class="text-sm flex flex-col items-center gap-1">
                                    <span>مدت پرواز</span>
                                    <span>{course.duration}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-row gap-3 lg:items-center">
                        <span><i class="fi fi-rs-marker ml-2 mr-1"></i>{{ $journey['destination_location']['name_fa'] }}</span>
                        @if ($tour->origin_id !==  $journey['destination_location']['id'])
                            <span class="h-fit text-xs bg-dark-moss-green text-white px-2 py-1 rounded-full">
                                {{-- {farsiNumber(tour_destination.number_of_nights)} شب اقامت --}}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
            {{-- <div key={course.id} class="flex flex-wrap lg:flex-col justify-between lg:gap-4 w-full">
                        <div class={`${i > 0 && 'lg:hidden'} flex gap-3 lg:items-center`}>
                            <span><i class="ml-2 mr-1 fi fi-rs-marker"></i>{course.origin.name_fa}</span>
                        </div>
                        <div class="w-full order-last lg:order-none self-stretch flex flex-col lg:flex-row items-center">
                            <div class={`p-2 -my-4 lg:-mx-3 flex items-center justify-center rounded-full z-20 border-black/10 bg-beige ${course.transportation_type == 'A' ? 'border-t rotate-180 lg:border-t-0 lg:border-b lg:rotate-90' : 'border-b lg:border-b-0 lg:border-l'}`}>
                                <i class="w-8 h-8 flex items-center justify-center rounded-full bg-vanilla fi fi-rs-plane-alt"></i>
                            </div>
                            <div class="w-full h-fit pb-2 pt-6 px-3 lg:py-2 lg:px-6 bg-white border border-black/10 shadow-md rounded-lg grid grid-cols-3 place-content-center place-items-center gap-y-4 lg:flex lg:flex-row items-center justify-between">
                                <div class="flex items-center gap-3 text-xs w-24">
                                    <span><i class="text-xl fi fi-rs-tower-control"></i></span>
                                    <div>
                                        <span class="font-bold">{course.departure.code}</span>
                                        <br />
                                        <span>{course.departure.name_fa || course.departure.name}</span>
                                    </div>
                                </div>
                                <div class="px-6 text-2xl">
                                    <span class="h-8 fi fi-rs-arrow-left"></span>
                                </div>
                                <div class="flex items-center gap-3 text-xs w-24">
                                    <span><i class="text-xl fi fi-rs-tower-control"></i></span>
                                    <div>
                                        <span class="font-bold">{course.arrival.code}</span>
                                        <br />
                                        <span>{course.arrival.name_fa || course.arrival.name}</span>
                                    </div>
                                </div>
                                <div class="flex flex-col items-center text-xs gap-2 h-auto col-span-full pb-5 lg:p-0">
                                    <img class="p-1 bg-antiFlashWhite/50 rounded-full" src={`${process.env.NEXT_PUBLIC_API_URL}/storage/${course.transportation_firm.logo}`} alt="airline logo" height={45} width={45}/>
                                    <span>{course.transportation_firm.name_fa || course.transportation_firm.name}</span>
                                </div>
                                <div class="flex flex-col items-center gap-3">
                                    <span class="font-semibold text-sm hidden">ECONOMY</span>
                                    <div class="flex items-center gap-2 text-3xl">
                                        <i class="fi fi-rs-luggage-cart h-6"></i>
                                        <div class="text-sm flex flex-col items-center gap-1">
                                            <span>بار مجاز</span>
                                            <span>{course.baggage}Kg</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 text-3xl">
                                    <i class="fi fi-rs-clock h-6"></i>
                                    <div class="text-sm flex flex-col items-center gap-1">
                                        <span>ساعت پرواز</span>
                                        <span>{course.departure_time}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 text-3xl">
                                    <i class="fi fi-rs-duration h-6"></i>
                                    <div class="text-sm flex flex-col items-center gap-1">
                                        <span>مدت پرواز</span>
                                        <span>{course.duration}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-row gap-3 lg:items-center">
                            <span><i class="fi fi-rs-marker ml-2 mr-1"></i>{course.destination.name_fa}</span>
                            {tour_destination && (
                                <span class="h-fit text-xs bg-dark-moss-green text-white px-2 py-1 rounded-full">
                                    {farsiNumber(tour_destination.number_of_nights)} شب اقامت
                                </span>
                            )}
                        </div>
                    </div> --}}
        </div>
    </section>
</main>