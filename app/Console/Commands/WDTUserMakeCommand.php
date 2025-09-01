<?php

namespace App\Console\Commands;

use App\Models\User;
use Bouncer;
use Hash;
use Illuminate\Console\Command;
use Silber\Bouncer\Database\Role;

/**
 * Create user through artisan
 *
 * Based on https://gist.github.com/meigwilym/d8ac0b724b4ef9c20ed7768c92838d92?permalink_comment_id=2277328#gistcomment-2277328
 */
class WDTUserMakeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new user';

    protected $rolesMap = [];

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        //$this->rolesMap = Role::all()->pluck('title', 'id')->toArray();

        do {
            $details  = $this->askForUserDetails($details ?? null);
            $firstname     = $details['first_name'];
            $lastname     = $details['last_name'];
            $email    = $details['email'];
            $password = $details['password'];
            //$role     = $details['role'];
        } while (!$this->confirm("Create user $lastname $lastname <$email>?", true));

        $user = User::forceCreate(['first_name' => $firstname, 'last_name' => $lastname, 'email' => $email, 'password' => Hash::make($password)]);
        //$user->roles()->attach(array_flip($this->rolesMap)[$role]);
        $this->info("Created new user #{$user->id}");
    }

    /**
     * @param null $defaults
     * @return array
     */
    protected function askForUserDetails($defaults = null)
    {
        $first_name     = $this->ask('First name of user?', $defaults['first_name'] ?? null);
        $last_name     = $this->ask('Last name of user?', $defaults['last_name'] ?? null);
        $email    = $this->askUniqueEmail('Email Address for user?', $defaults['email'] ?? null);
        $password = $this->ask('Password for user? (will be visible)', $defaults['password'] ?? null);
        $role     = null;//$this->choice('Which role should this user have?', $this->rolesMap, $defaults['role'] ?? null);

        return compact('first_name', 'last_name', 'email', 'password', 'role');
    }

    /**
     * @param      $message
     * @param null $default
     * @return string
     */
    protected function askUniqueEmail($message, $default = null)
    {
        do {
            $email = $this->ask($message, $default);
        } while (!$this->checkEmailIsValid($email) || !$this->checkEmailIsUnique($email));

        return $email;
    }

    /**
     * @param $email
     * @return bool
     */
    protected function checkEmailIsValid($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Sorry, "' . $email . '" is not a valid email address!');
            return false;
        }

        return true;
    }

    /**
     * @param $email
     * @return bool
     */
    public function checkEmailIsUnique($email)
    {
        if ($existingUser = User::whereEmail($email)->first()) {
            $this->error('Sorry, "' . $existingUser->email . '" is already in use by ' . $existingUser->name . '!');
            return false;
        }

        return true;
    }
}
