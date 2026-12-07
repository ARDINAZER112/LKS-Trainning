// php artisan make:request StoreVacancyRequest   -- use: lihat 01 [FormRequest]
// Error 422 otomatis lewat handler ValidationException di bootstrap/app.php (file 02)

class StoreVacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;              // false = otomatis 403
    }

    public function rules(): array
    {
        return [
            'vacancy_id' => 'required|exists:job_vacancies,id',
            'positions'   => 'required|array|min:1',
            'positions.*' => 'integer|exists:vacancy_positions,id',
            'notes'       => 'nullable|string',
            'issue_type'  => ['required', Rule::in(['A', 'B'])],
            'email'       => ['required', 'email', Rule::unique('users', 'email')->ignore($this->user()?->id)],
        ];
    }

    public function messages(): array
    {
        return [
            'vacancy_id.required' => 'Vacancy wajib diisi',
        ];
    }
}

// pakai di controller:
//   public function store(StoreVacancyRequest $request) { $data = $request->validated(); ... }

// ---- aturan validasi yang paling sering keluar
// required | nullable | sometimes | string | integer | numeric | boolean | array | date
// date_format:Y-m-d | digits:16 | min:6 | max:255 | between:1,5 | size:16
// in:male,female | exists:tabel,kolom | unique:tabel,kolom | confirmed | email | image | mimes:jpg,png | max:2048
