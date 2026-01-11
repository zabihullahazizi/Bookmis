const hourEl   = document.getElementById("hourHand");
const minuteEl = document.getElementById("minuteHand");
const secondEl = document.getElementById("secondHand");


let hourDeg   = parseFloat(hourEl.style.transform.replace(/[^\d.-]/g,'')); 
let minuteDeg = parseFloat(minuteEl.style.transform.replace(/[^\d.-]/g,'')); 
let secondDeg = parseFloat(secondEl.style.transform.replace(/[^\d.-]/g,'')); 



function updateTickingMode() {
  minuteDeg += 0.1;          
  hourDeg   += (0.5 / 60);   

  if (minuteDeg >= 360) minuteDeg -= 360;
  if (hourDeg   >= 360) hourDeg   -= 360;

  hourEl.style.transform   = `rotate(${hourDeg}deg)`;
  minuteEl.style.transform = `rotate(${minuteDeg}deg)`;
}

setInterval(updateTickingMode, 1000);



function smoothSecond() {
  const now = new Date();
  const s   = now.getSeconds();
  const ms  = now.getMilliseconds();

  const smoothSeconds = s + ms / 1000;
  const secondAngle = smoothSeconds * 6;

  secondEl.style.transform = `rotate(${secondAngle}deg)`;

  requestAnimationFrame(smoothSecond);
}

requestAnimationFrame(smoothSecond);
