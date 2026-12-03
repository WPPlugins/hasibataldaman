=== hasibataldaman ===
Contributors: taniimax
Tags: calculator, social-security, saudi-arabia, pension, aldaman
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Estimate your expected monthly pension from Saudi Arabia's Developed Social Security program, based on family size and income.

== Description ==

hasibataldaman allows WordPress site owners and publishers to easily embed an interactive, accurate Social Security Calculator for Saudi Arabia's Developed Social Security program inside any post, page, or widget area using a simple shortcode.

All calculations run locally in the browser using standard modern JavaScript, without slowing down your website. The calculator is developed by the team at [hasibataldaman](https://hasibataldaman.com/) and follows the official calculation method of the Developed Social Security program.

= How it works =

The calculator estimates the monthly pension in three steps:

1. It finds the computed minimum pension for the family: 1,320 SAR for the head of household or independent person, plus 660 SAR for each eligible dependent.
2. It finds the computed income: 50% of earned income plus 100% of countable unearned income.
3. It subtracts the computed income from the computed minimum pension.

Official formula: Pension = Computed minimum pension − Computed income.

Amounts follow the announcement of the Ministry of Human Resources and Social Development of 12 January 2026.

= Key Features =

* Accurate pension estimate based on eligible dependents and family income
* Official amounts: 1,320 SAR for the head of household, 660 SAR per eligible dependent
* Income rules: 50% of earned income counted, 100% of countable unearned income
* Step-by-step result: estimated pension, computed income, and computed minimum pension
* RTL and Arabic interface, responsive on mobile and desktop
* Ultra-fast performance: pure browser JavaScript with zero external library dependencies
* Optional attribution link to hasibataldaman

= Shortcode Usage =

Add the following shortcode to any post, page, or widget:

[hasibataldaman]

To enable the optional attribution footer link:

[hasibataldaman credit="yes"]

You can also enable the attribution link by default from Settings -> حاسبة الضمان.

== Installation ==

1. Upload the `hasibataldaman` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to 'Settings -> حاسبة الضمان' to copy the shortcode and configure options.

== Frequently Asked Questions ==

= Does this calculator decide my official eligibility? =

No. The calculator gives an independent estimate only. It does not determine official eligibility or the pension amount approved by the Ministry of Human Resources and Social Development.

= Which amounts does the calculator use? =

1,320 SAR for the head of household or independent person, and 660 SAR for each eligible dependent, following the Ministry's announcement of 12 January 2026.

= How do I show the credit link? =

Use `[hasibataldaman credit="yes"]`, or enable it by default from Settings -> حاسبة الضمان.

== Changelog ==

= 1.0.0 =
* Initial release.
