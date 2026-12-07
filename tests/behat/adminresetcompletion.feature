@block @block_adminresetcompletion
Feature: Reset a student's completion
  Background:
    Given the following "courses" exist:
      | fullname | shortname | category | enablecompletion |
      | Course 1 | C1 | 0 | 1 |
      | Course 2 | C2 | 0 | 0 |
    And the following "users" exist:
      | username | firstname | lastname | email |
      | student1 | Student | 1 | student1@example.com |
      | teacher1 | Teacher | 1 | teacher1@example.com |
    And the following "course enrolments" exist:
      | user | course | role |
      | student1 | C1 | student |
      | teacher1 | C1 | editingteacher |
    And the following "activity" exists:
      | activity | page |
      | course | C1 |
      | name | Page 1 |
      | completion | 1 |

  @javascript
  Scenario: Administrator resets completed data
    Given reset completion fixture exists for "student1" in "C1"
    And I am on the "C1" "course" page logged in as "admin"
    And I turn editing mode on
    And I add the "Admin completion reset" block
    And I should see "Select a student to reset their completion and supported activity data."
    When I click on "Select a student" "link"
    And I set the field "Student" to "Student 1"
    And I press "Continue"
    Then I should see "Reset completion and activity data for Student 1? This cannot be undone."
    When I press "Reset completion"
    Then I should see "Completion data for Student 1 was reset successfully."
    And reset course completion is absent for "student1" in "C1"
    And "Student 1" user has not completed "Page 1" activity

  Scenario: Teacher cannot use the reset page
    Given I am on the "C1" "course" page logged in as "admin"
    And I turn editing mode on
    And I add the "Admin completion reset" block
    And I am on the "C1" "course" page logged in as "teacher1"
    Then I should not see "Select a student"
    Then visiting the reset page for "C1" reports error "Sorry, but you do not currently have permissions to do that"

  Scenario: Completion disabled
    Given I am on the "C2" "course" page logged in as "admin"
    And I turn editing mode on
    When I add the "Admin completion reset" block
    Then I should see "Completion tracking is not enabled for this course."
