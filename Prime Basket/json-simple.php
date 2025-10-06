<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>JSON Simple Demo</title>
    <style>
      body {
        font-family: Segoe UI, Arial, sans-serif;
        background: #f7f9fb;
        padding: 18px;
      }
      .wrap {
        max-width: 900px;
        margin: 0 auto;
        background: #fff;
        padding: 16px;
        border-radius: 8px;
      }
      .row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
      }
      .panel {
        flex: 1 1 280px;
        background: #fbfdff;
        padding: 10px;
        border-radius: 6px;
      }
      button {
        background: #0a9f5a;
        color: #fff;
        border: 0;
        padding: 8px 10px;
        border-radius: 6px;
      }
      pre {
        background: #0f1724;
        color: #e6eef8;
        padding: 12px;
        border-radius: 6px;
        overflow: auto;
      }
      .small {
        font-size: 13px;
        color: #556;
      }
    </style>
  </head>
  <body>
    <div class="wrap">
      <h1>JSON & Array Methods Demo</h1>
      <p class="small">
        Simple demo: parse JSON, render lists, and use map/filter/find/sort.
      </p>

      <div class="row">
        <div class="panel">
          <h3>Events</h3>
          <pre id="eventsJson"></pre>
          <button id="showEvents">Render Events</button>
          <ul id="eventsList"></ul>
        </div>

        <div class="panel">
          <h3>Students</h3>
          <pre id="studentsJson"></pre>
          <button id="showStudents">Render Students</button>
          <ul id="studentsList"></ul>
        </div>
      </div>

      <div style="margin-top: 12px">
        <button id="demoArrayOps">Demo Array Methods (console)</button>
        <span class="small">Open console to see results</span>
      </div>
    </div>

    <script>
      const eventsJSON =
        '[{"id":1,"title":"Orientation","date":"2025-10-10","location":"Auditorium"},{"id":2,"title":"Hackathon","date":"2025-11-05","location":"Lab A"},{"id":3,"title":"Workshop","date":"2025-10-22","location":"Room 101"}]';
      const studentsJSON =
        '[{"roll":101,"name":"Aisha","age":20,"courses":["JS","HTML"]},{"roll":102,"name":"Bala","age":22,"courses":["CSS","Design"]},{"roll":103,"name":"Chen","age":19,"courses":["Math","Physics"]}]';

      function parseJSON(str) {
        try {
          return JSON.parse(str);
        } catch (e) {
          return [];
        }
      }

      function renderList(id, items, format) {
        const ul = document.getElementById(id);
        ul.innerHTML = "";
        items.forEach((it) => {
          const li = document.createElement("li");
          li.innerHTML = format(it);
          ul.appendChild(li);
        });
      }

      document.getElementById("eventsJson").textContent = eventsJSON;
      document.getElementById("studentsJson").textContent = studentsJSON;

      document.getElementById("showEvents").addEventListener("click", () => {
        const events = parseJSON(eventsJSON);
        renderList(
          "eventsList",
          events,
          (e) => `${e.date} — ${e.title} @ ${e.location}`
        );
      });

      document.getElementById("showStudents").addEventListener("click", () => {
        const students = parseJSON(studentsJSON);
        renderList(
          "studentsList",
          students,
          (s) =>
            `<strong>${s.name}</strong> (roll ${s.roll}) — age ${
              s.age
            } <span class="small">courses: ${s.courses.join(", ")}</span>`
        );
      });

      document.getElementById("demoArrayOps").addEventListener("click", () => {
        const students = parseJSON(studentsJSON);
        console.group("Array demo");
        console.log(
          "names (map):",
          students.map((s) => s.name)
        );
        console.log(
          "age>=20 (filter):",
          students.filter((s) => s.age >= 20)
        );
        console.log(
          "find roll 102:",
          students.find((s) => s.roll === 102)
        );
        console.log(
          "sorted by age:",
          [...students].sort((a, b) => a.age - b.age)
        );
        console.groupEnd();
        alert("See console for array method output");
      });
    </script>
  </body>
</html>
