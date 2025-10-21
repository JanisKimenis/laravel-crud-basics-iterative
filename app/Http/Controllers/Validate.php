<!-- namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Validate extends Request
{
    public function authorize():bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'quantity' => 'required|Integer',
            'description' => 'required',
        ];
    }
    public function messages(): array
    {
        return[
            'name.required' => 'Lūdzu, ievadiet, vārdu.',
            'name.max' => 'Vārds nedrīkst būt garāk par :max simboliem',
            'quantity.required' => 'Lūdzu, ievadiet, daudzumu.',
            'quantity.Integer' => 'Daudzumam ir jābūt skaitlim.',
            'description.required' => 'Lūdzu ievadiet aprakstu',
        ];
    }

} -->
