// Open the browser's print dialog from the result page.
const printDetails = document.getElementById('printDetails');
if (printDetails) printDetails.addEventListener('click', () => window.print());
