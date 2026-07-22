<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Events - Eventure</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
    <?php
        include("header.html");
    ?>
 
<div class="header">
    <img src="images/event creat.jpeg" id="img-event" style="height: 130%;">
<div class="img-overlay"></div>

    <h2 style="text-align: center;" id="event">
        Create New Events
      </h2>
        <div class="card-event" style="width: 40rem;" id="card">
            <h2 id="picture-file">Choose The Picture</h2>
            <label for="formFile" class="form-label"></label>
        <input class="form-control" type="file" id="formFile" required>
            <div class="card-body">
                <h4 id="small">Enter Event Name</h4>
                <input class="form-control" type="form" id="formfile" required>
                <h4 id="small">Address</h4>
                <input class="form-control" type="form" id="formfile" required>
                <h4 id="small">Description</h4>
                <input class="form-control" type="form" id="formfile" required>
                <h4 id="small">Ticket Price</h4>
                <input class="form-control" type="form" id="formfile" required>

              <h5 class="card-title font-family: 'Arial', sans-serif; " id="artist-name"></h5>
              <p class="card-text" id="caption"></p>
              <select class="form-select form-select-sm" aria-label="Small select example" id="select">
                <option selected >Select the time</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="7">7</option>
                <option value="8">8</option>
                <option value="9">9</option>
                <option value="10">10</option>
                <option value="11">11</option>
                <option value="12">12</option>
              </select>
              <select class="form-select form-select-sm" aria-label="Select minute" id="select">
                <option selected >Select the minute</option>
                <option value="00">:00</option>
                <option value="01">:01</option>
                <option value="02">:02</option>
                <option value="03">:03</option>
                <option value="04">:04</option>
                <option value="05">:05</option>
                <option value="06">:06</option>
                <option value="07">:07</option>
                <option value="08">:08</option>
                <option value="09">:09</option>
                <option value="10">:10</option>
                <option value="11">:11</option>
                <option value="12">:12</option>
                <option value="13">:13</option>
                <option value="14">:14</option>
                <option value="15">:15</option>
                <option value="16">:16</option>
                <option value="17">:17</option>
                <option value="18">:18</option>
                <option value="19">:19</option>
                <option value="20">:20</option>
                <option value="21">:21</option>
                <option value="22">:22</option>
                <option value="23">:23</option>
                <option value="24">:24</option>
                <option value="25">:25</option>
                <option value="26">:26</option>
                <option value="27">:27</option>
                <option value="28">:28</option>
                <option value="29">:29</option>
                <option value="30">:30</option>
                <option value="31">:31</option>
                <option value="32">:32</option>
                <option value="33">:33</option>
                <option value="34">:34</option>
                <option value="35">:35</option>
                <option value="36">:36</option>
                <option value="37">:37</option>
                <option value="38">:38</option>
                <option value="39">:39</option>
                <option value="40">:40</option>
                <option value="41">:41</option>
                <option value="42">:42</option>
                <option value="43">:43</option>
                <option value="44">:44</option>
                <option value="45">:45</option>
                <option value="46">:46</option>
                <option value="47">:47</option>
                <option value="48">:48</option>
                <option value="49">:49</option>
                <option value="50">:50</option>
                <option value="51">:51</option>
                <option value="52">:52</option>
                <option value="53">:53</option>
                <option value="54">:54</option>
                <option value="55">:55</option>
                <option value="56">:56</option>
                <option value="57">:57</option>
                <option value="58">:58</option>
                <option value="59">:59</option>
            </select>
            
              <select class="form-select form-select-sm" aria-label="Small select example" id="select">
                <option selected >PM or AM</option>
                <option value="1">AM</option>
                <option value="2">PM</option>

              </select>
              <a href="#" class="btn btn-primary" id="submit">Submit</a>
              
            </div>
          </div>
       

    
 
</body>
</html>