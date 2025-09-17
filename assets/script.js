let pdfDoc = null,
	pageNum = 1,
	pageIsRendering = false,
	pageNumIsPending = null;
const scale = 1.5,
	canvas = document.getElementById("pdf-render"),
	ctx = canvas.getContext("2d");

const renderPage = (num) => {
	pageIsRendering = true;

	pdfDoc.getPage(num).then((page) => {
		const viewport = page.getViewport({
			scale,
		});
		canvas.height = viewport.height;
		canvas.width = viewport.width;

		const renderContext = {
			canvasContext: ctx,
			viewport,
		};

		page.render(renderContext).promise.then(() => {
			pageIsRendering = false;
			if (pageNumIsPending !== null) {
				renderPage(pageNumIsPending);
				pageNumIsPending = null;
			}
		});

		document.getElementById("page-input").value = num;
	});
};

const queueRenderPage = (num) => {
	if (pageIsRendering) {
		pageNumIsPending = num;
	} else {
		renderPage(num);
	}
};

const showPrevPage = () => {
	if (pageNum <= 1) return;
	pageNum--;
	queueRenderPage(pageNum);
};

const showNextPage = () => {
	if (pageNum >= pdfDoc.numPages) return;
	pageNum++;
	queueRenderPage(pageNum);
};

const onPageInputTyping = () => {
	const inputPageNum = parseInt(
		document.getElementById("page-input").value,
		10
	);
	if (
		!isNaN(inputPageNum) &&
		inputPageNum >= 1 &&
		inputPageNum <= pdfDoc.numPages
	) {
		pageNum = inputPageNum;
		queueRenderPage(pageNum);
	}
};

pdfjsLib
	.getDocument(url)
	.promise.then((pdfDoc_) => {
		pdfDoc = pdfDoc_;
		document.getElementById("page-count").textContent = pdfDoc.numPages;
		renderPage(pageNum);
	})
	.catch((err) => {
		console.error(err);
		const errorDiv = document.createElement("div");
		errorDiv.className = "error";
		errorDiv.appendChild(document.createTextNode(err.message));
		document.body.insertBefore(errorDiv, canvas);
		document.querySelector(".pdf-container").style.display = "none";
	});

document.getElementById("prev-page").addEventListener("click", showPrevPage);
document.getElementById("next-page").addEventListener("click", showNextPage);
document
	.getElementById("page-input")
	.addEventListener("input", onPageInputTyping);

document.onkeydown = function (e) {
	if (e.key === "F12" || (e.ctrlKey && e.key === "U")) {
		alert("Function Disabled!");
		return false;
	}
};

document.oncontextmenu = function () {
	alert("Function Disabled!");
	return false;
};
