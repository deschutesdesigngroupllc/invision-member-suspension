# Member Suspension for Invision Community

Member Suspension lets administrators suspend and unsuspend member accounts from the member's profile in the Admin Control Panel. A suspended member cannot sign in, and if they are already signed in they see only a suspension notice instead of the site. Suspending a member can also add them to one or more groups, and the member is notified by email when their account is suspended or unsuspended.

## Features

- **Suspend and unsuspend from the ACP**: a Suspension block on the ACP member profile has **Suspend Member** and **Unsuspend Member** buttons, and shows when the suspension was last updated.
- **Suspension banner**: a suspended member's ACP profile shows a "Suspended" message with a **Remove Suspension** button.
- **Login blocking**: suspended members cannot sign in and see a message explaining that their account is suspended.
- **Site lockout**: a suspended member who is already signed in sees only a suspension page (HTTP 403).
- **Suspension groups**: suspended members are added to the secondary groups you choose, and removed from them when unsuspended.
- **Notifications**: members receive a notification and email, with content you write, when they are suspended or unsuspended.

## Requirements

- Invision Community 4.7 (the application uses the 4.x hook system)
- PHP 8.0 or later

## Installation

1. Obtain the application package (`.tar` file) from [Deschutes Design Group](https://deschutesdesigngroup.com).
2. In the Admin Control Panel, go to **System > Site Features > Applications**.
3. Click **Install**, upload the `.tar` file, and follow the prompts.

The application source is in the `src` directory of this repository.

## Configuration

Go to **Member Suspension > Settings** in the ACP:

- **Suspension Group**: the groups a member is added to when suspended. They are removed from these groups when unsuspended.
- **Suspension Email**: the content of the email sent to a member when they are suspended.
- **Unsuspension Email**: the content of the email sent to a member when they are unsuspended.

To suspend a member, open their profile in the ACP (**Members > Members**) and click **Suspend Member** in the Suspension block.

## Support

For support and other questions, visit [https://deschutesdesigngroup.com](https://deschutesdesigngroup.com).

## License

This is source-available software, free to use. You may install and run it on your own sites and contribute improvements back through issues and pull requests. You may not copy, redistribute, resell, or use any part of it in other works without written permission from Deschutes Design Group LLC. See [LICENSE.md](LICENSE.md) for the full terms.
