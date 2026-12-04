// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * @module     local_deepler/local/privacy_confirmation
 * @file       amd/src/local/privacy_confirmation.js
 * @copyright  2026 Bruno Baudry
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define([
    'core/str',
    'core/modal_save_cancel',
    'core/modal_events',
    'core/notification'
], (Str, ModalSaveCancel, ModalEvents, Notification) => {
    const COOKIE_NAME = 'local_deepler_privacy_confirmation';
    const COOKIE_MAX_AGE = 31536000;
    let confirmationInProgress = false;

    /**
     * Check whether the reminder has been dismissed for this API plan.
     *
     * @param {boolean} isFree
     * @returns {boolean}
     */
    const hasDismissedReminder = (isFree) => {
        const cookieName = `${COOKIE_NAME}_${isFree ? 'free' : 'pro'}`;
        return document.cookie.split(';').some((cookie) => cookie.trim() === `${cookieName}=1`);
    };

    /**
     * Store the reminder preference for this API plan.
     *
     * @param {boolean} isFree
     */
    const dismissReminder = (isFree) => {
        const cookieName = `${COOKIE_NAME}_${isFree ? 'free' : 'pro'}`;
        const secureAttribute = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = `${cookieName}=1; Max-Age=${COOKIE_MAX_AGE}; Path=/; SameSite=Lax${secureAttribute}`;
    };

    /**
     * Confirm that content may be sent to the configured DeepL API plan.
     *
     * @param {boolean} isFree
     * @returns {Promise<boolean>}
     */
    const confirm = async(isFree) => {
        if (confirmationInProgress) {
            return false;
        }
        confirmationInProgress = true;

        try {
            if (hasDismissedReminder(isFree)) {
                return true;
            }

            const stringRequests = [
                {key: 'privacyconfirmation:title', component: 'local_deepler'},
                {
                    key: isFree ? 'privacyconfirmation:free' : 'privacyconfirmation:pro',
                    component: 'local_deepler'
                },
                {
                    key: isFree ? 'privacyconfirmation:continuefree' : 'privacyconfirmation:continuepro',
                    component: 'local_deepler'
                },
                {key: 'privacyconfirmation:dontremind', component: 'local_deepler'}
            ];
            const [title, message, continueLabel, dontRemindLabel] = await Str.get_strings(stringRequests);
            const body = `${message}
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="local_deepler_privacy_dont_remind">
                    <label class="form-check-label" for="local_deepler_privacy_dont_remind">${dontRemindLabel}</label>
                </div>`;

            const modal = await ModalSaveCancel.create({
                title: title,
                body: body,
                buttons: {save: continueLabel},
                removeOnClose: true,
                show: true
            });

            return await new Promise((resolve) => {
                let settled = false;
                const settle = (confirmed) => {
                    if (!settled) {
                        settled = true;
                        resolve(confirmed);
                    }
                };

                const root = modal.getRoot();
                root.on(ModalEvents.save, () => {
                    const checkbox = document.getElementById('local_deepler_privacy_dont_remind');
                    if (checkbox && checkbox.checked) {
                        dismissReminder(isFree);
                    }
                    settle(true);
                });
                root.on(ModalEvents.cancel, () => settle(false));
                root.on(ModalEvents.hidden, () => settle(false));
            });
        } catch (error) {
            Notification.exception(error);
            return false;
        } finally {
            confirmationInProgress = false;
        }
    };

    return {
        confirm: confirm
    };
});