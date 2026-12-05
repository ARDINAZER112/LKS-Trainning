@extends('admin.layout')
@section('title', 'Fixtures')
@section('content')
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
                                    <th class="p-3 border-r border-black">
                                        Status
                                    </th>
                                    <th class="p-3 text-center">Tickets</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black">
                                @foreach ($fixtures as $f)
                                <tr class="hover:bg-black/5">
                                    <td class="p-3 border-r border-black">
                                        <span class="border border-black px-1.5 py-0.5 text-xs font-bold font-mono">{{ $f->stage }}</span>
                                    </td>
                                    <td class="p-3 border-r border-black font-bold">
                                        {{ $f->home->flag }} {{ $f->home->code }} vs {{ $f->away->code }} {{ $f->away->flag }}
                                    </td>
                                    <td class="p-3 border-r border-black">{{ $f->stadium }}</td>
                                    <td class="p-3 border-r border-black">{{ $f->datetime }}</td>
                                    <td class="p-3 border-r border-black">{{ $f->status }}</td>
                                    <td class="p-3 text-center font-mono">
                                        <table class="w-full text-left border-collapse">
                                            <thead>
                                                <tr class="border border-black bg-stone-50 text-xs uppercase tracking-wider font-bold">
                                                    <th class="px-1.5 py-1.5 border-r border-black">Section</th>
                                                    <th class="px-1.5 py-1.5 border-r border-black">Remaining / Total</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-black">
                                                @foreach ($f->tickets as $t)
                                                <tr>
                                                    <td class="border bg-white border-black px-1.5 py-0.5">{{ $t->stadiumSection->name }}</td>
                                                    <td class="border bg-white border-black px-1.5 py-0.5">{{ number_format($t->remaining_quota) }} / {{ number_format($t->quota) }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
@endsection
