// Dashboard admin: statistik, tabel, aksi approve/decline  -- use: lihat 01 [Controller Web]

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'accepted_applications' => DB::table('job_applications')->where('application_status', 'ACCEPTED')->count(),
            'remaining_quota'       => DB::table('vacancy_positions')->sum('remaining_quota'),
            'verified_citizens'     => DB::table('validations')->where('status', 'ACCEPTED')->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}

class VacancyWebController extends Controller
{
    public function index()
    {
        $vacancies = JobVacancy::with(['category', 'regional', 'positions'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('vacancies.index', compact('vacancies'));
    }
}

class RegionalWebController extends Controller
{
    public function index()
    {
        $regionals = Regional::orderBy('province')->orderBy('district')->get();
        return view('regionals.index', compact('regionals'));
    }
}

class ValidationWebController extends Controller
{
    public function index()
    {
        $validations = CitizenValidation::with(['user', 'category'])->orderBy('id')->get();
        return view('validations.index', compact('validations'));
    }

    public function update(Request $request, CitizenValidation $validation)
    {
        $data = $request->validate([
            'status'          => 'required|in:ACCEPTED,DECLINED',
            'validator_notes' => 'nullable|string',
        ]);

        $validation->update($data + ['validator_id' => $request->user()->id]);

        return back()->with('success', 'Validation updated');
    }
}
