
@extends('admin.layout')
@section('title', 'stadiums')
@section('content')
<section id="stadiums" class="space-y-6 scroll-mt-10">
                    <div class="border-b border-black pb-3">
                        <h2 class="text-lg font-bold uppercase tracking-tight">
                            Stadium List
                        </h2>
                    </div>

                    <div
                        data-testid="stadium-list"
                        class="grid grid-cols-1 lg:grid-cols-2 gap-6"
                    >
                        <!-- Card Stadium 1 -->
                        @foreach ($stadiums as $s)
                        <div
                            data-testid="stadium-item"
                            class="border border-black p-4 space-y-3"
                        >
                            <div
                                class="flex justify-between items-start border-b border-black pb-2"
                            >
                                <div>
                                    <h3
                                        data-testid="stadium-name"
                                        class="font-bold text-base uppercase"
                                    >
                                       {{ $s->name }}
                                    </h3>
                                    <p
                                        data-testid="stadium-city"
                                        class="text-xs text-stone-500 uppercase"
                                    >
                                        {{$s->city}}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p
                                        class="text-xs uppercase text-stone-500 font-bold"
                                    >
                                        Total Cap
                                    </p>
                                    <p
                                        data-testid="stadium-capacity"
                                        class="font-mono font-bold"
                                    >
                                        {{number_format($s->capacity)}}
                                    </p>
                                </div>
                            </div>
                            <div>
                                <p
                                    class="text-xs uppercase tracking-wider font-bold mb-2"
                                >
                                    Sections Config:
                                </p>
                                <div
                                    class="grid grid-cols-2 gap-2 text-xs font-mono"
                                >
                                @foreach ($s->sections as $sec)
                                    <div
                                        data-testid="stadium-section"
                                        class="border border-dashed border-black p-2 flex justify-between"
                                    >
                                        <span data-testid="stadium-section-name"
                                            >{{$sec->name}}</span
                                        >
                                        <strong
                                            data-testid="stadium-section-capacity"
                                            >{{ number_format($sec->capacity) }}</strong
                                        >
                                    </div>
                                @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
@endsection
