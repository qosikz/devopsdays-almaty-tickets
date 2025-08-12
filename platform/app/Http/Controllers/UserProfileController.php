<?php

namespace App\Http\Controllers;

use App\Helpers\UserProfileService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    /**
     * @var UserProfileService
     */
    private $service;

    public function __construct(UserProfileService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $user = User::query()->with('technologies', 'workExperiencies')->find(auth()->id());

        return view('admin.content.profile.index', compact('user'));
    }

    public function edit()
    {
        $user = User::query()->with('technologies', 'workExperiencies')->find(auth()->id());

        return view('admin.content.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate(
            [
                'firstname' => 'required|string',
                'lastname' => 'required|string',
                'middlename' => 'nullable|string',
                'phone' => 'nullable|string',
                'email' => 'nullable|email',
                'location' => 'nullable|string',
                'education' => 'nullable|string',
                'position' => 'nullable|string',
                'link_linkedin' => 'nullable|url',
                'link_telegram' => 'nullable|url',
                'photo' => 'nullable|image|mimes:jpg,png',
                'technology_name.*' => 'required|string',
                'technology_level.*' => 'required|integer|min:1|max:100',
                'work_experiency_year.*' => 'required|string',
                'work_experiency_position.*' => 'required|string',
                'work_experiency_place.*' => 'required|string',
                'work_experiency_description.*' => 'required|string',
            ]
        );

        $this->service->update($request->all());

        return redirect('edit/profile');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',

                function($attribute, $value, $fail)
                {
                    if(!$this->checkPassword($value))
                    {
                        $fail('The '.$attribute.' is invalid.');
                    }
                },
            ],

            'new_password' => [
                'required',

                'string',

                'min:5',
            ],
        ]);

        $this->service->updatePassword($request->new_password);

        return redirect()->back();
    }

    private function checkPassword($password): bool
    {
        return (Hash::check($password, User::query()->find(auth()->id())->password));
    }
}
