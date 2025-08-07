// Select needed elements
const taskInput = document.getElementById("task_input");
const taskList = document.getElementById("task_list");
const pageBody = document.getElementById("page_body");
const totalCounter = document.getElementById("total_tasks");
const completedCounter = document.getElementById("completed_tasks");

let totalCount = 0;
let completedCount = 0;

// Add Task
function addTask() {
  const taskText = taskInput.value.trim();
  if (taskText === "") {
    alert("Please enter a task.");
    return;
  }

  const li = document.createElement("li");

  const checkbox = document.createElement("input");
  checkbox.type = "checkbox";
  checkbox.setAttribute("onclick", "markDone(this)");

  const span = document.createElement("span");
  span.innerText = taskText;
  span.className = "task-text";
  span.style = " background-color: rgba(145, 145, 162, 1); padding: 0.2rem; border-radius: 5px;";

  const editBtn = document.createElement("button");
  editBtn.innerText = "Edit";
  editBtn.className = "edit-btn";
  editBtn.setAttribute("onclick", "editTask(this)");

  const deleteBtn = document.createElement("button");
  deleteBtn.innerText = "Delete";
  deleteBtn.className = "delete-btn";
  deleteBtn.setAttribute("onclick", "deleteTask(this)");

  li.appendChild(checkbox);
  li.appendChild(span);
  li.appendChild(editBtn);
  li.appendChild(deleteBtn);
  taskList.appendChild(li);

  taskInput.value = "";
  totalCount++;
  updateCounters();
}

// Mark as Done
function markDone(checkbox) {
  const span = checkbox.nextElementSibling;
  if (checkbox.checked) {
    span.style.textDecoration = "line-through";
    span.style.opacity = 0.5;
    completedCount++;
  } else {
    span.style.textDecoration = "none";
    span.style.opacity = 1;
    completedCount--;
  }
  updateCounters();
}

// Delete Task
function deleteTask(button) {
  const li = button.parentElement;
  const checkbox = li.querySelector("input[type='checkbox']");
  if (checkbox.checked) completedCount--;
  taskList.removeChild(li);
  totalCount--;
  updateCounters();
}

// Edit Task
function editTask(button) {
  const li = button.parentElement;
  const span = li.querySelector(".task-text");

  if (button.innerText === "Edit") {
    const input = document.createElement("input");
    input.type = "text";
    input.value = span.innerText;
    input.className = "edit-input";
    li.replaceChild(input, span);
    button.innerText = "Save";
  } else {
    const input = li.querySelector(".edit-input");
    const newSpan = document.createElement("span");
    newSpan.innerText = input.value.trim() || "Untitled";
    newSpan.className = "task-text";
    li.replaceChild(newSpan, input);
    button.innerText = "Edit";
  }
}

// Clear All Tasks
function clearAllTasks() {
  if (confirm("Are you sure you want to delete all tasks?")) {
    taskList.innerHTML = "";  
    totalCount = 0;
    completedCount = 0;
    updateCounters();
  }
}

// Update task counters
function updateCounters() {
  totalCounter.innerText = "Total Tasks: " + totalCount;
  completedCounter.innerText = "Completed: " + completedCount;
}

// Toggle Theme
function toggleTheme() {
  pageBody.classList.toggle("dark-theme");
  pageBody.classList.toggle("light-theme");
} 