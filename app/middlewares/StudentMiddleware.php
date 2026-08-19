<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * StudentMiddleware
 *
 * Protects the /student/profile route with a nursery-rhyme themed
 * access condition (unique to this laboratory activity).
 *
 * The visitor must know the "magic rhyme word" and pass it in the URL
 * query string, e.g.:
 *
 *   http://127.0.0.1/student/profile?rhyme=moonjump
 *
 * On first successful visit with the correct rhyme word, access is
 * stored in the session so the profile page stays reachable afterwards.
 * Anyone who visits /student/profile without ever supplying the correct
 * word is bounced back to the home page with a "denied" flag so the
 * home page can show a friendly nursery-rhyme-style message.
 */
class StudentMiddleware
{
	const RHYME_WORD = 'moonjump';

	/**
	 * Handle the incoming request.
	 *
	 * @param Closure $next
	 * @return mixed
	 */
	public function handle(Closure $next)
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		// Already granted access earlier in this session.
		if (!empty($_SESSION['student_access'])) {
			return $next();
		}

		// First-time access: check the rhyme word passed via ?rhyme=...
		if (isset($_GET['rhyme']) && $_GET['rhyme'] === self::RHYME_WORD) {
			$_SESSION['student_access'] = true;
			return $next();
		}

		// Not allowed yet -> bounce back to the student home page.
		redirect(site_url('student') . '?denied=1');
	}
}
