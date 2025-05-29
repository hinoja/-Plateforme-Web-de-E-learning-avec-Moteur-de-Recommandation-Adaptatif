@extends('back.layout')

@section('title', 'Mes revenus')

@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-sm-12">
                <div class="page-sub-header">
                    <h3 class="page-title">Mes revenus</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-comman w-100">
                <div class="card-body">
                    <div class="db-widgets d-flex justify-content-between align-items-center">
                        <div class="db-info">
                            <h6>Revenus totaux</h6>
                            <h3>{{ number_format($totalEarnings, 2) }} €</h3>
                        </div>
                        <div class="db-icon">
                            <img src="{{ asset('assets/img/icons/dash-icon-01.svg') }}" alt="Dashboard Icon">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card card-table comman-shadow">
                <div class="card-body">
                    <div class="page-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="page-title">Historique des revenus</h3>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped">
                            <thead class="student-thread">
                                <tr>
                                    <th>Date</th>
                                    <th>Cours</th>
                                    <th>Étudiant</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($earnings as $earning)
                                    <tr>
                                        <td>{{ $earning->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <h2 class="table-avatar">
                                                <a
                                                    href="{{ route('courses.show', $earning->course) }}">{{ $earning->course->title }}</a>
                                            </h2>
                                        </td>
                                        <td>{{ $earning->learner->user->first_name }}
                                            {{ $earning->learner->user->last_name }}</td>
                                        <td>{{ number_format($earning->amount, 2) }} €</td>
                                        <td>
                                            <span class="badge badge-success">Payé</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-sm-12">
                            {{ $earnings->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables/datatables.min.css') }}">
@endsection

@section('scripts')
    <script src="{{ asset('assets/plugins/datatables/datatables.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.datatable').DataTable({
                ordering: false,
                searching: false,
                paging: false,
            });
        });
    </script>
@endsection
