<div data-profile-modal class="fixed inset-0 z-50 hidden flex items-start justify-center overflow-y-auto bg-slate-900/70 px-4 py-6 sm:px-6 md:items-center">
    <div data-profile-modal-card class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl sm:my-8 max-h-[90vh] overflow-y-auto">

        @include('partials.profile.profile_modal_form', [
            'user' => $user,
            'profilePicUrl' => $profilePicUrl,
            'defaultProfilePicUrl' => $defaultProfilePicUrl,
            'canRemoveProfilePic' => $canRemoveProfilePic,
            'showPasswordFields' => $showPasswordFields
        ])

    </div>
</div>
