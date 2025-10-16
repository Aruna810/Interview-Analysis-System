<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
if(!isset($_SESSION['interview_role'])){
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['interview_role'];

// Define questions, correct answers, and keywords
$all_questions = [
    'HR'=>[
        ['type'=>'text','q'=>'Tell me about yourself?','keywords'=>['teamwork','communication','experience']],
        ['type'=>'multiple','q'=>'Which HR tools are you familiar with?',
         'options'=>['Workday','SAP SuccessFactors','Zoho People','BambooHR'],
         'correct'=>['Workday','SAP SuccessFactors','Zoho People']],
        ['type'=>'text','q'=>'How do you handle employee conflict?','keywords'=>['mediation','discussion','solution']],
        ['type'=>'multiple','q'=>'Choose key HR responsibilities:',
         'options'=>['Recruitment','Payroll','Marketing','Team Management'],
         'correct'=>['Recruitment','Payroll','Team Management']],
        ['type'=>'text','q'=>'How do you ensure compliance with labor laws?','keywords'=>['policy','law','regulation']],
        ['type'=>'text','q'=>'Describe a time you improved HR process.','keywords'=>['improvement','efficiency','process']],
        ['type'=>'multiple','q'=>'Select HR skills you have:',
         'options'=>['Communication','Leadership','Python','Excel'],
         'correct'=>['Communication','Leadership','Excel']],
        ['type'=>'text','q'=>'What motivates you to work in HR?','keywords'=>['growth','help','team']],
        ['type'=>'text','q'=>'How do you measure employee satisfaction?','keywords'=>['survey','feedback','performance']],
        ['type'=>'multiple','q'=>'Preferred interview technique:',
         'options'=>['Behavioral','Technical','Stress Test','Group Discussion'],
         'correct'=>['Behavioral','Group Discussion']],
    ],

    'Manager'=>[
        ['type'=>'text','q'=>'Describe your management style?','keywords'=>['leadership','collaboration','delegation']],
        ['type'=>'text','q'=>'How do you motivate your team?','keywords'=>['encourage','reward','goal']],
        ['type'=>'multiple','q'=>'Select key manager responsibilities:',
         'options'=>['Project Planning','Team Management','Coding','Budgeting'],
         'correct'=>['Project Planning','Team Management','Budgeting']],
        ['type'=>'text','q'=>'Give an example of resolving conflict.','keywords'=>['solution','communication','mediation']],
        ['type'=>'text','q'=>'How do you handle deadlines?','keywords'=>['planning','prioritize','schedule']],
        ['type'=>'multiple','q'=>'Select leadership qualities:',
         'options'=>['Decision Making','Empathy','Programming','Negotiation'],
         'correct'=>['Decision Making','Empathy','Negotiation']],
        ['type'=>'text','q'=>'How do you set team goals?','keywords'=>['objective','target','plan']],
        ['type'=>'text','q'=>'How do you handle underperforming employees?','keywords'=>['feedback','improvement','mentoring']],
        ['type'=>'text','q'=>'How do you prioritize tasks?','keywords'=>['importance','urgency','schedule']],
        ['type'=>'multiple','q'=>'Choose tools you use:',
         'options'=>['Trello','Jira','Slack','Photoshop'],
         'correct'=>['Trello','Jira','Slack']],
    ],

    'Software Developer'=>[
        ['type'=>'text','q'=>'Introduce yourself and your programming experience?','keywords'=>['Python','Java','project','experience']],
        ['type'=>'multiple','q'=>'Which languages are you proficient in?',
         'options'=>['Python','Java','PHP','Photoshop'],
         'correct'=>['Python','Java','PHP']],
        ['type'=>'text','q'=>'Describe a challenging project you completed.','keywords'=>['problem','solution','project']],
        ['type'=>'text','q'=>'How do you handle bugs in code?','keywords'=>['debug','test','fix']],
        ['type'=>'multiple','q'=>'Preferred development methodology:',
         'options'=>['Agile','Waterfall','Scrum','Kanban'],
         'correct'=>['Agile','Scrum','Kanban']],
        ['type'=>'text','q'=>'Explain a time you improved code performance.','keywords'=>['optimize','speed','efficiency']],
        ['type'=>'multiple','q'=>'Select version control tools:',
         'options'=>['Git','SVN','Docker','Figma'],
         'correct'=>['Git','SVN']],
        ['type'=>'text','q'=>'How do you test your code?','keywords'=>['unit test','integration','debug']],
        ['type'=>'text','q'=>'Explain a complex algorithm you implemented.','keywords'=>['algorithm','data structure','optimization']],
        ['type'=>'multiple','q'=>'Preferred IDEs:',
         'options'=>['VS Code','PyCharm','Eclipse','Excel'],
         'correct'=>['VS Code','PyCharm','Eclipse']],
    ],

    // You can continue for Tester, Designer, Marketing in same format
];

// Load questions for role
$questions = $all_questions[$role];

// Handle form submission
if(isset($_POST['submit_answers'])){
    $total_score = 0;

    foreach($questions as $i => $q){
        $answer = isset($_POST['answer_'.$i]) ? $_POST['answer_'.$i] : '';
        $answer_text = is_array($answer) ? implode(", ",$answer) : $answer;

        $score = 0;

        if($q['type']=='multiple' && isset($q['correct'])){
            $correct_options = $q['correct'];
            $user_options = is_array($answer) ? $answer : [$answer];
            foreach($user_options as $opt){
                if(in_array($opt, $correct_options)){
                    $score += 10; // 10 points per correct option
                }
            }
        } elseif($q['type']=='text' && isset($q['keywords'])){
            foreach($q['keywords'] as $kw){
                if(stripos($answer_text, $kw)!==false){
                    $score += 5; // 5 points per keyword match
                }
            }
        }

        $total_score += $score;

        // Grammar check
        $grammar = "No major issues";
        if(preg_match('/\bi am go\b/i',$answer_text)) $grammar="Found possible mistakes";

        // Found keywords
        $found_keywords = [];
        if(isset($q['keywords'])){
            foreach($q['keywords'] as $kw){
                if(stripos($answer_text,$kw)!==false) $found_keywords[] = $kw;
            }
        }
        $keyword_result = count($found_keywords)>0 ? implode(', ',$found_keywords) : 'No keywords found';

        $conn->query("INSERT INTO answers (user_id,question,answer,score,grammar,keywords)
                      VALUES ($user_id,'".$q['q']."','".$answer_text."',$score,'".$grammar."','".$keyword_result."')");
    }

    $_SESSION['total_score'] = $total_score;
    header("Location: result.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $role; ?> Interview</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f0f2f5;}
.card{margin:30px auto; max-width:800px; padding:30px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.2);}
textarea{height:100px;}
</style>
</head>
<body>
<div class="card">
<h3 class="text-center mb-4"><?php echo $role; ?> Interview Questions</h3>
<form method="POST">
<?php foreach($questions as $i=>$q): ?>
    <div class="mb-4">
        <label class="form-label"><?php echo ($i+1).". ".$q['q']; ?></label>
        <?php if($q['type']=='text'): ?>
            <textarea class="form-control" name="answer_<?php echo $i; ?>" required></textarea>
        <?php elseif($q['type']=='multiple'): ?>
            <?php foreach($q['options'] as $option): ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="answer_<?php echo $i; ?>[]" value="<?php echo $option; ?>">
                    <label class="form-check-label"><?php echo $option; ?></label>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <button type="button" onclick="startRec(<?php echo $i; ?>)">🎤 Record Answer</button>
            <textarea class="form-control mt-2" name="answer_<?php echo $i; ?>" id="voiceAnswer<?php echo $i; ?>" placeholder="Voice answer will appear here" required></textarea>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
<button type="submit" name="submit_answers" class="btn btn-success w-100">Submit Answers</button>
</form>
</div>

<script>
function startRec(index){
    var recognition = new webkitSpeechRecognition();
    recognition.lang = "en-US";
    recognition.onresult = function(event){
        document.getElementById('voiceAnswer'+index).value = event.results[0][0].transcript;
    }
    recognition.start();
}
</script>
</body>
</html>




