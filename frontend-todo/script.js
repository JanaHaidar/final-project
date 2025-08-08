const addBtn = document.getElementById("add_btn");
const taskInput = document.getElementById("task_input");
const taskList = document.getElementById("task_list");
const themeToggle = document.getElementById("theme_toggle");
const pageBody = document.getElementById("page_body");

class Task {
  constructor(taskname) {
    this.taskname = taskname;
  }
}

const tasks = [];

addBtn.addEventListener("click", function () {
  const taskName = taskInput.value.trim();
  if (!taskName) return;

  const newTask = new Task(taskName);
  tasks.push(newTask);
  console.log(tasks);

  const li = document.createElement("li");

  const checkbox = document.createElement("input");
  checkbox.type = "checkbox";
  checkbox.addEventListener("change", () => {
    span.classList.toggle("completed", checkbox.checked);
  });

  const span = document.createElement("span");
  span.textContent = taskName;
  span.style.marginLeft = "8px";

  const editBtn = document.createElement("button");
  editBtn.textContent = "Edit";
  editBtn.style.marginLeft = "10px";

  editBtn.addEventListener("click", function () {
    if (editBtn.textContent === "Edit") {
      const input = document.createElement("input");
      input.type = "text";
      input.value = span.textContent;

      li.insertBefore(input, span);
      li.removeChild(span);

      editBtn.textContent = "Save";
    } else {
      const input = li.querySelector("input");
      const updatedName = input.value.trim();

      if (updatedName) {
        span.textContent = updatedName;
      }

      li.insertBefore(span, input);
      li.removeChild(input);

      editBtn.textContent = "Edit";
    }
  });

  const deleteBtn = document.createElement("button");
  deleteBtn.textContent = "Delete";
  deleteBtn.style.marginLeft = "10px";
  deleteBtn.addEventListener("click", () => {
    li.remove();
  });

  li.appendChild(checkbox);
  li.appendChild(span);
  li.appendChild(editBtn);
  li.appendChild(deleteBtn);
  taskList.appendChild(li);

  taskInput.value = "";
});

themeToggle.addEventListener("click", () => {
  pageBody.classList.toggle("dark-theme");
  pageBody.classList.toggle("light-theme");
});