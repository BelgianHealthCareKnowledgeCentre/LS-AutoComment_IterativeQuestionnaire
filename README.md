# autoCommentIterativeQuestionnaire

Module for Lime Survey - Creates automatic comment questions, and for iterative quesitonnaires, create a new questionnaire from a previous round questionnaire

## Compatibility

Since version 5.0.0, the plugin works only with LimeSurvey 7 or later. For LimeSurvey 3 to 6, use version 4.2 from the [LimeSurvey-6 branch](https://gitlab.com/SondagesPro/managament/autoCommentIterativeQuestionnaire/-/tree/LimeSurvey-6).

It can be installed on LimeSurvey 5 and 6, but it is disabled there: the survey settings and the plugin settings only show a message saying that the plugin is not usable with this LimeSurvey version. This allows you to update the plugin before updating LimeSurvey to version 7. The plugin works again as soon as LimeSurvey is updated.

## Installation

### Via GIT
- Go to your LimeSurvey Directory (version 7 or later, see Compatibility)
- Clone in plugins/autoCommentIterativeQuestionnaire directory

To update an existing installation while LimeSurvey 5 or 6 is still installed (before updating LimeSurvey to version 7):
- Go to plugins/autoCommentIterativeQuestionnaire directory
- Pull the new version (`git pull`)
- The plugin is disabled until LimeSurvey is updated to version 7

### Via ZIP dowload
- Get the file zip and uncompress it
- Move the files included to plugins/autoCommentIterativeQuestionnaire directory

To update an existing installation while LimeSurvey 5 or 6 is still installed (before updating LimeSurvey to version 7):
- Get the new zip file and replace the files in plugins/autoCommentIterativeQuestionnaire directory, or upload it with the plugin manager
- The plugin is disabled until LimeSurvey is updated to version 7

See [Install and activate a plugin for LimeSurvey](https://extensions.sondages.pro/about/article/install-and-activate-a-plugin-for-limesurvey) for more information.

## Contribute

Issue and pull request are welcome on [gitlab](https://gitlab.com/SondagesPro/autoCommentIterativeQuestionnaire). You can use [github](https://github.com/BelgianHealthCareKnowledgeCentre/LS-AutoComment_IterativeQuestionnaire) too …

Translation fix or new translation can be done at [translate.sondages.pro](https://translate.sondages.pro/projects/autocommentiterativequestionnaire/).

## Home page & Copyright
- Copyright © 2014-2026 Belgian Health Care Knowledge Centre (KCE) <http://www.kce.fgov.be/>
- Copyright © 2014-2026 Denis Chenu <http://sondages.pro>
- Licence : GNU General Affero Public License <https://www.gnu.org/licenses/agpl-3.0.html>

## Acknowledgements

If you find this project useful, you can support its development through [Donate](https://support.sondages.pro/open.php?topicId=12), [Liberapay](https://liberapay.com/SondagesPro/), or [OpenCollective](https://opencollective.com/sondagespro). Thank you!

Code quality and security are continuously analyzed by [SonarCloud](https://sonarcloud.io/), [CodeRabbit](https://coderabbit.ai/), [Snyk](https://snyk.io/), and [Semgrep](https://semgrep.dev/).

Development is assisted by AI tools, including [Claude Code](https://claude.com/product/claude-code) and [ChatGPT](https://chatgpt.com/).

Thanks to GitLab for providing the hosting platform, and to SonarCloud, CodeRabbit, Snyk, and Semgrep for making their services available to open source projects.
