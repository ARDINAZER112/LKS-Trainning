@extends('admin.layout')
@section('title', 'teams')
@section('content')
<!-- 5. VIEW TEAMS -->
                <section id="teams" class="space-y-6 scroll-mt-10 mb-20">
                    <div class="border-b border-black pb-3">
                        <h2 class="text-lg font-bold uppercase tracking-tight">
                            Teams
                        </h2>
                    </div>

                    <div
                        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4"
                    >
                    @foreach ($teams as $t)
                    <!-- Team item -->
                        <div
                            data-testid="team-item"
                            class="border border-black p-4 flex flex-col items-center justify-center text-center space-y-2"
                        >
                            <span
                                data-testid="team-flag"
                                class="text-3xl"
                                title="France Flag"
                                >{{$t->flag}}</span
                            >
                            <div>
                                <p
                                    data-testid="team-name"
                                    class="font-bold uppercase tracking-tight"
                                >
                                    {{$t->name}}
                                </p>
                                <p
                                    data-testid="team-code"
                                    class="text-xs font-mono text-stone-500"
                                >
                                    {{$t->code}}
                                </p>
                            </div>
                        </div>
                    @endforeach
                    </div>
                </section>
@endsection

