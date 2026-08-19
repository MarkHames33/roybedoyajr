<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

/**
 * StudentController
 *
 * Handles the "Over the Moon" Student Information Portal laboratory
 * activity (nursery-rhyme themed, professional-copy student portal).
 * - index()   : Student portal home page (public) — this IS the site's landing page.
 * - profile() : Student profile record page (protected by StudentMiddleware).
 */
class StudentController extends Controller
{
	/**
	 * Student record used by both the home and profile pages.
	 *
	 * ⚠️ EDIT ME: course, year, section, email, address, contact, and
	 * social links below are placeholders. Replace them with your real,
	 * official details before you take your submission screenshots (per
	 * the "Individualization Requirement" in the activity sheet).
	 */
	private function student_data()
	{
		return [
			'student_id'  => '2024-00004',
			'name'        => 'Roy Bedoya',
			'course'      => 'BS Information Technology',        // EDIT ME
			'year'        => '2nd Year',                         // EDIT ME
			'section'     => 'A',                                // EDIT ME
			'email'       => 'roy.bedoya@example.edu.ph',        // EDIT ME
			'address'     => 'Oriental Mindoro',                 // EDIT ME
			'contact'     => '0900-000-0000',                    // EDIT ME
			'status'      => 'Person with Disability (PWD)',
			'skills'      => 'PHP, Web Development, Problem Solving',
			'hobbies'     => 'Reading, Gaming, Exploring new tech',
			'description' => 'BS Information Technology student focused on building '
				. 'reliable, accessible web applications.',
			'facebook'    => 'https://facebook.com/roy.bedoya',  // EDIT ME
			'github'      => 'https://github.com/roybedoya',     // EDIT ME
		];
	}

	/**
	 * GET /  and  GET /student
	 * Student portal home page — this is the application's actual landing page.
	 */
	public function index()
	{
		$data = [
			'page_title' => 'Student Information Portal | Home',
			'student'    => $this->student_data(),
		];

		$this->call->view('student/home', $data);
	}

	/**
	 * GET /student/profile
	 * Student profile record page. Reached only if StudentMiddleware allows access.
	 */
	public function profile()
	{
		$data = [
			'page_title' => 'Student Information Portal | Profile',
			'student'    => $this->student_data(),
		];

		$this->call->view('student/profile', $data);
	}
}
