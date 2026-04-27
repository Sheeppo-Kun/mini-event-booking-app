<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mini Event Booking App</title>

<style>
body { font-family: Arial; padding:20px; background:#f5f5f5; }

.card {
    background:white;
    border-radius:10px;
    padding:15px;
    margin:10px 0;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.status {
    display:inline-block;
    padding:5px 10px;
    border-radius:5px;
    color:white;
    font-size:12px;
}

.open { background:green; }
.full { background:red; }

button {
    padding:6px 12px;
    border:none;
    background:#007bff;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

button:hover {
    background:#0056b3;
}

button:disabled {
    background:gray;
    cursor:not-allowed;
}

.message {
    margin-top: 15px;
    padding: 10px;
    border-radius: 6px;
    color: white;
    font-weight: bold;
}

.success { background-color: green; }
.error { background-color: red; }
</style>

</head>
<body>

<h1>🎉 Mini Event Booking App</h1>

<h2>📋 Event List</h2>

<?php foreach ($events as $event): ?>
<div class="card">

    <h3><?php echo $event['name']; ?></h3>

    <p>📅 Date: <?php echo $event['date']; ?></p>

    <p>🎟 Slots: <?php echo $event['slots']; ?></p>

    <p>
        Status:
        <?php if ($event['slots'] > 0): ?>
            <span class="status open">🟢 Open</span>
        <?php else: ?>
            <span class="status full">🔴 Full</span>
        <?php endif; ?>
    </p>

    <button 
        onclick="selectEvent(<?php echo $event['id']; ?>)"
        <?php echo $event['slots'] <= 0 ? 'disabled' : ''; ?>
    >
        Book this
    </button>

</div>
<?php endforeach; ?>

<h2>📝 Book Event</h2>

<form id="form">
<input type="text" id="name" placeholder="Your Name"><br><br>
<input type="number" id="event_id" placeholder="Event ID"><br><br>
<button type="submit">Book</button>
</form>

<div id="messageBox" class="message" style="display:none;"></div>

<script>

function selectEvent(id){
    document.getElementById('event_id').value = id;
}

document.getElementById('form').addEventListener('submit', function(e){
    e.preventDefault();

    fetch('/book',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify({
            name: document.getElementById('name').value,
            event_id: parseInt(document.getElementById('event_id').value)
        })
    })
    .then(res => res.json())
    .then(data => {
        let box = document.getElementById('messageBox');

        box.style.display = 'block';

        if (data.message) {
            box.className = 'message success';
            box.innerText = "✅ " + data.message;
        } else {
            box.className = 'message error';
            box.innerText = "❌ " + data.error;
        }

        setTimeout(() => {
            box.style.display = 'none';
        }, 3000);
    });
});

</script>

</body>
</html>