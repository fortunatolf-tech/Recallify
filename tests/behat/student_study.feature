@mod @mod_recallify @javascript
Feature: Learners complete a server-backed Recallify review
  In order to retain authored knowledge
  As a learner
  I need to reveal an answer and record my self-assessment

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email               |
      | student1 | Student   | One      | student1@example.com |
    And the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "course enrolments" exist:
      | user     | course | role    |
      | student1 | C1     | student |
    And the following "activities" exist:
      | activity  | name           | course | idnumber | intro                    |
      | recallify | Recallify Demo | C1     | deck1    | Practise a little often. |
    And the following Recallify cards exist:
      | activity       | front                         | back              | tags    |
      | Recallify Demo | Which organelle produces ATP? | The mitochondrion. | biology |

  Scenario: Reveal and rate a due card, then finish the session
    When I log in as "student1"
    And I am on "Course 1" course homepage
    And I follow "Recallify Demo"
    And I follow "Study now"
    And I press "Start study session"
    Then I should see "Which organelle produces ATP?"
    And I should not see "The mitochondrion."
    And I press "Show answer"
    And I should see "The mitochondrion."
    And I press "Good"
    And I should see "Answer recorded."
    And I press "Finish session"
    And I should see "Session finished."
