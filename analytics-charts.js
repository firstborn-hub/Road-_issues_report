// PIE CHART

new Chart(
document.getElementById("pieChart"),
{
type:"pie",

data:{
labels:[
"Potholes",
"Streetlights",
"Drainage",
"Road Signs",
"Bridges"
],

datasets:[{
data:[40,25,15,10,10]
}]
}
}
);


// BAR CHART

new Chart(
document.getElementById("barChart"),
{
type:"bar",

data:{
labels:[
"Jan","Feb","Mar",
"Apr","May","Jun"
],

datasets:[{
label:"Reports",
data:[
120,180,220,
190,260,280
]
}]
}
}
);


// LINE CHART

new Chart(
document.getElementById("lineChart"),
{
type:"line",

data:{
labels:[
"Jan","Feb","Mar",
"Apr","May","Jun"
],

datasets:[{
label:"Resolved Issues",
data:[
80,120,170,
150,230,260
]
}]
}
}
);
