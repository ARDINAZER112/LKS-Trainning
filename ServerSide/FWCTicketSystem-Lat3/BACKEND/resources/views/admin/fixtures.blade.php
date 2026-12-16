@extends('admin.layout')
@section('title', 'fixtures')
@section('content')
   <!-- 2. KELOLA FIXTURES (TABLE) -->
                <section id="fixtures" class="space-y-6 scroll-mt-10">
                    <div
                        class="border-b border-black pb-3 flex justify-between items-end"
                    >
                        <h2 class="text-lg font-bold uppercase tracking-tight">
                            Fixtures
                        </h2>
                    </div>

                    <div class="overflow-x-auto border border-black">
                        <table
                            data-testid="fixture-table"
                            class="w-full text-left border-collapse"
                        >
                            <thead>
                                <tr
                                    class="border-b border-black bg-stone-50 text-xs uppercase tracking-wider font-bold"
                                >
                                    <th class="p-3 border-r border-black">
                                        Stage
                                    </th>
                                    <th class="p-3 border-r border-black">
                                        Match
                                    </th>
                                    <th class="p-3 border-r border-black">
                                        Stadium
                                    </th>
                                    <th class="p-3 border-r border-black">
                                        Date & Time
                                    </th>
                                    <th class="p-3 text-center">Tickets</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black">
                                @foreach ( $fixtures as $f )
                                    @php
                                    $start = \Carbon\Carbon::parse($f->getRawOriginal('match_datetime'), 'UTC');
                                    $status = now()->It($start) ? 'Upcoming' : (now()->It($start->copy()->addMinute(120)) ? 'Ongoing' : 'Finished');
                                    @endphp
                                    <tr class="hover:bg-black/5">
                                    <td class="p-3 border-r border-black">
                                        <span
                                            class="border border-black px-1.5 py-0.5 text-xs font-bold font-mono"
                                            >{{ $f->stage }}</span
                                        >
                                    </td>
                                    <td
                                        class="p-3 border-r border-black font-bold"
                                    >
                                        {{ $f->homeTeam->flag }} {{ $f->homeTeam->code }} VS {{ $f->awayTeam->code }} {{ $f->awayTeam->flag }}
                                    </td>
                                    <td class="p-3 border-r border-black">
                                        {{ $f->stadium->name }}
                                    </td>
                                    <td class="p-3 border-r border-black">
                                        {{ \App\Support\Present::jkt($f->getRawOriginal('match_datetime')) }}
                                    </td>
                                    <td class="p-3 text-center font-mono">
                                        {{ $status }}
                                    </td>
                                    <td>
                                    </td>
                                        @foreach ($f->FixturesTicket as $t )
                                            {{ $t->stadiumSection->name }} : {{ number_format($t->remaining_quota) }} / {{ number_format($t->quota) }}<br>
                                        @endforeach
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
@endsection
