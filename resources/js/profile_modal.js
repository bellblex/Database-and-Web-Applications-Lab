export function setupProfileModal() {
    const profileModal = document.querySelector('[data-profile-modal]');
    const openButtons = document.querySelectorAll('[data-open-profile-modal]');
    const closeButtons = document.querySelectorAll('[data-close-profile-modal]');
    
    const profileNameInput = document.getElementById('profile-username');
    const profilePictureInput = document.getElementById('profile-picture-input');
    const profilePicturePreview = document.querySelector('[data-profile-picture-preview]');
    const defaultProfilePictureUrl = profilePicturePreview?.dataset.profilePictureDefault;
    const removeProfilePictureInput = document.querySelector('[data-remove-profile-picture-input]');
    const removeProfilePictureButton = document.querySelector('[data-remove-profile-picture]');
    
    let profilePictureObjectUrl = null;

    if (!profileModal) return;

    const openModal = () => {
        profileModal.classList.remove("hidden");
        profileModal.style.display = "flex";
        document.body.classList.add("overflow-hidden");
        profileNameInput?.focus();
    };

    const closeModal = () => {
        profileModal.classList.add("hidden");
        profileModal.style.display = "none";
        document.body.classList.remove("overflow-hidden");
    };

    // OPEN BUTTONS
    openButtons.forEach(btn => btn.addEventListener("click", openModal));
    closeButtons.forEach(btn => btn.addEventListener("click", closeModal));

    profileModal.addEventListener("click", e => {
        if (e.target === profileModal) closeModal();
    });

    document.addEventListener("keydown", e => {
        if (e.key === "Escape") closeModal();
    });

    // OPEN AUTOMATICALLY IF THERE WERE ERRORS
    if (document.getElementById("profile-modal-open-on-error")) {
        openModal();
    }

    // PROFILE PICTURE PREVIEW
    profilePictureInput?.addEventListener("change", () => {
        if (!profilePictureInput.files?.length) return;

        if (profilePictureObjectUrl) {
            URL.revokeObjectURL(profilePictureObjectUrl);
        }

        profilePictureObjectUrl = URL.createObjectURL(profilePictureInput.files[0]);
        profilePicturePreview.src = profilePictureObjectUrl;

        removeProfilePictureInput.value = "0";
        removeProfilePictureButton.disabled = false;
    });

    // REMOVE PROFILE PICTURE
    removeProfilePictureButton?.addEventListener("click", () => {
        if (!defaultProfilePictureUrl) return;

        if (profilePictureObjectUrl) {
            URL.revokeObjectURL(profilePictureObjectUrl);
        }

        profilePictureInput.value = "";
        profilePicturePreview.src = defaultProfilePictureUrl;
        removeProfilePictureInput.value = "1";

        removeProfilePictureButton.disabled = true;
    });

    // SWITCH ENTRE SECÇÕES
    const profileSection = document.querySelector('[data-profile-section]');
    const passwordSection = document.querySelector('[data-password-section]');
    const openPasswordBtn = document.querySelector('[data-open-password-section]');
    const backToProfileBtn = document.querySelector('[data-back-to-profile]');

    if (openPasswordBtn) {
        openPasswordBtn.addEventListener("click", () => {
            profileSection.classList.add("hidden");
            passwordSection.classList.remove("hidden");

            const firstInput = passwordSection.querySelector("input");
            if (firstInput) firstInput.focus();
        });
    }

    if (backToProfileBtn) {
        backToProfileBtn.addEventListener("click", () => {
            passwordSection.classList.add("hidden");
            profileSection.classList.remove("hidden");
        });
    }

    // AUTO-OPEN PASSWORD SECTION IF ERROR CAME FROM PASSWORD VALIDATION
    if (document.querySelector('.text-rose-600[data-error-password]')) {
        profileSection.classList.add("hidden");
        passwordSection.classList.remove("hidden");
    }

    // PASSWORD STRENGTH CRITERIA EVALUATION
    const passwordInput = document.getElementById('profile-password');
    const criteriaList = document.querySelector('[data-password-criteria]');

    function updatePasswordCriteria(value) {
        if (!criteriaList) return;

        const status = {
            length: value.length >= 8,
            uppercase: /[A-Z]/.test(value),
            lowercase: /[a-z]/.test(value),
            number: /\d/.test(value),
            symbol: /[^A-Za-z0-9]/.test(value),
        };

        Object.entries(status).forEach(([key, passed]) => {
            const item = criteriaList.querySelector(`[data-criterion="${key}"]`);
            if (!item) return;

            const dot = item.querySelector("span");

            item.classList.toggle("text-emerald-600", passed);
            item.classList.toggle("text-slate-500", !passed);

            dot.classList.toggle("bg-emerald-500", passed);
            dot.classList.toggle("bg-slate-300", !passed);
        });
    }

    passwordInput?.addEventListener("input", e => {
        updatePasswordCriteria(e.target.value);
    });

    // PASSWORD VISIBILITY TOGGLE
    document.querySelectorAll('[data-password-visibility-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) return;

            // Toggle type
            const showing = input.type === "password";
            input.type = showing ? "text" : "password";

            // Toggle icon
            const icon = button.querySelector("i");
            if (icon) {
                icon.classList.toggle("bi-eye", showing);
                icon.classList.toggle("bi-eye-slash", !showing);
            }
        });
    });

}
