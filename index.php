<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Select a file</title>
  <link rel="stylesheet" href="./view/css/index.css">
</head>
<body>
  <main class="card">
    <h1 class="card__title">Select a file</h1>

    <form class="form"id="form" enctype="multipart/form-data">

      <!-- File input -->
      <div class="field">
        <label class="file-picker" for="file-input">
          <span class="file-picker__button">Choose file</span>
          <span class="file-picker__hint">No file selected</span>
        </label>
        <input class="file-input" type="file" id="file-input" name="file">
        <!-- Show the name of the uploaded file here -->
        <p class="file-name" id="file-name" aria-live="polite"></p>
      </div>

      <!-- Column names dropdown -->
      <div class="field">
        <label class="field__label" for="column-select">Column</label>
        <select class="select" id="column-select" name="column">
          <!-- Column names are added here -->
        </select>
      </div>

      <!-- Process button -->
      <button class="btn" type="submit">Process</button>
    </form>
  </main>
  <script>

function inputElement() {
    return document.getElementById('file-input');
}

const file_input = inputElement();

function showFileName() {

    file_input.addEventListener("change", async (e) => {

        const file = e.target.files[0];

        if (!file) return;

        document.getElementById("file-name").textContent = file.name;

        console.log("Selected file:", file.name);

        await main_(file);

    });
}

showFileName();


async function sentFile(file) {

    try {
        const endPoint = "./controller/UploadFileController/file_upload_controller.php";

        const formData = new FormData();
        formData.append("file", file);

        const responseData = await fetch(endPoint, {
            method: "POST",
            body: formData
        });

        if (!responseData.ok) {
            throw new Error(`Upload HTTP Error: ${responseData.status}`);
        }

        const data = await responseData.json();

        console.log("Upload response:", data);

        return data;

    } catch (er) {
        console.error("Upload error:", er);
        throw er;
    }
}


async function fetchColumnNames(path) {

    try {
        const endPoint = "./controller/GetAllColumns/fetchColumns.php";

        const responseData = await fetch(endPoint, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ path: path })
        });

        if (!responseData.ok) {
            throw new Error(`Columns HTTP Error: ${responseData.status}`);
        }

        const data = await responseData.json();

        console.log("Columns response:", data);

        return data;

    } catch (er) {
        console.error("Fetch columns error:", er);
        throw er;
    }
}


async function main_(file) {

    try {

        console.log("Starting upload...");

        const column_select = document.getElementById("column-select");

        column_select.innerHTML = '<option value="">Loading columns...</option>';

        const res = await sentFile(file);

        if (res.message === "The file is uploades & save") {

            const res_ = await fetchColumnNames(res.path);

            column_select.innerHTML = '<option value="">Select a column</option>';

            const cols_ = res_.cols;

            for (let i = 0; i < cols_.length; i++) {

                const option = document.createElement("option");

                option.value = cols_[i];
                option.textContent = cols_[i].toUpperCase();

                column_select.appendChild(option);
            }

        } else {

            column_select.innerHTML = '<option value="">Upload failed</option>';

            console.error("Upload failed:", res);

        }

    } catch (error) {

        console.error("Main process error:", error);

    }
}

document.getElementById('form').addEventListener('submit',async (e)=>{
          
           e.preventDefault();
          //  const res = await sentFile();
          //  if(res.message=="The file is uploades & save"){
          //         const res_=await fetchColumnNames(res.path);
          //         const column_select = document.getElementById('column-select');
          //         column_select.innerHTML = '<option value="">Select a column</option>';
          //         const cols_ = res_.cols;
          //         for(let i=0;i<cols_.length;i++){
          //            const option = document.createElement("option");
          //                option.value=cols_[i];
          //                option.textContent=cols_[i].toUpperCase(); 
          //                column_select.appendChild(option);
          //         }
          //  }else{
          //      alert(res);
          //  }
});
  </script>
</body>
</html>