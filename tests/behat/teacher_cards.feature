@mod @mod_recallify @javascript
Feature: Teachers author and organise Recallify cards
  In order to prepare independent spaced practice
  As a teacher
  I need to create, edit, search and delete cards

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | One      | teacher1@example.com |
    And the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
    And the following "activities" exist:
      | activity  | name           | course | idnumber | intro                    |
      | recallify | Recallify Demo | C1     | deck1    | Practise a little often. |

  Scenario: Create, search, edit and delete an original card
    When I log in as "teacher1"
    And I am on "Course 1" course homepage
    And I follow "Recallify Demo"
    And I follow "Manage cards"
    And I follow "Add card"
    And I set the field "Prompt" to "What does homeostasis maintain?"
    And I set the field "Answer" to "Stable internal conditions."
    And I set the field "Tags" to "physiology"
    And I press "Save changes"
    Then I should see "Card created."
    And I set the field "Search prompts, answers or tags" to "physiology"
    And I press "Search"
    And I should see "What does homeostasis maintain?"
    And I follow "Edit"
    And I set the field "Prompt" to "What does cellular homeostasis maintain?"
    And I press "Save changes"
    And I should see "Card updated."
    And I follow "Delete"
    And I press "Delete"
    And I should see "Card deleted."
