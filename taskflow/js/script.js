document.addEventListener("DOMContentLoaded", () => {
  const tasks = document.querySelectorAll(".task");

  tasks.forEach(task => {
    task.addEventListener("mouseenter", () => {
      task.style.transform = "translateY(-2px)";
    });

    task.addEventListener("mouseleave", () => {
      task.style.transform = "translateY(0)";
    });
  });
});
