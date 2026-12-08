<!DOCTYPE html>
<html lang="EN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="myStyle.css?<?= time(); ?>">
    <title>Our Product</title>
</head>

<body>
    <?php include_once("commonCode.php");
    navigatorBar("Products", $lang);
    ?>
    <form>
        <select name="OptionToCompare">
            <option value=0 <?= (isset($_GET["PriceToCompareAgainst"]) && $_GET["PriceToCompareAgainst"]==0)?"selected":""?>>Equal</option>
            <option value=1<?= (isset($_GET["PriceToCompareAgainst"]) && $_GET["PriceToCompareAgainst"]==1)?"selected":""?>>Bigger than</option>
            <option value=2<?= (isset($_GET["PriceToCompareAgainst"]) && $_GET["PriceToCompareAgainst"]==2)?"selected":""?>>Smaller than</option>
        </select>
        <input name="PriceToCompareAgainst" type="number" step="0.01" value="<?= (isset($_GET["PriceToCompareAgainst"])) ? $_GET["PriceToCompareAgainst"] : "" ?>">
        <button type="submit">Filter</button>
    </form>
    <div class="AllItems">
        <?php
        $productFile = fopen("Products.csv", "r");
        fgets($productFile);

        while (!feof($productFile)) {
            $newProductLine = fgets($productFile);
            $oneProductArrayItems = explode(";", $newProductLine);
            if (count($oneProductArrayItems) == 6) {
                $bDisplayItem = true;
                if (isset($_GET["OptionToCompare"], $_GET["PriceToCompareAgainst"])) {
                    if ($_GET["OptionToCompare"] == 0) {
                        print("Comparing item prices<br>");
                        print($oneProductArrayItems[2]);
                        print("Comparing against: ".$_GET["PriceToCompareAgainst"]);
                        if ($oneProductArrayItems[2] != $_GET["PriceToCompareAgainst"]){
                            $bDisplayItem = false;
                        print("Success - Hide This Item");
                    }

                    if ($_GET["OptionToCompare"] == 1) {
                        if ($oneProductArrayItems[2] < $_GET["PriceToCompareAgainst"])
                            $bDisplayItem = false;
                    }
                    if ($_GET["OptionToCompare"] == 2) {
                        if ($oneProductArrayItems[2] > $_GET["PriceToCompareAgainst"])
                            $bDisplayItem = false;
                    }
                }
                if($bDisplayItem)
                    {
        ?>
                <div class="oneItem">
                    <h2><?= $oneProductArrayItems[0] ?></h2>
                    <img src="images/<?= $oneProductArrayItems[1] ?>" alt="<?= $oneProductArrayItems[0] ?>">
                    <p><?= $translations["ProductPrice"] ?><strong><?= $oneProductArrayItems[2] ?></strong></p>
                    <button><?= $translations["Product27"] ?></button>
                    <div>
                        <?=
                        ($lang == "EN") ? $oneProductArrayItems[3] : $oneProductArrayItems[4];
                        ?>
                    </div>
                    <div><?= $translations["StockText"] ?>:<?= $oneProductArrayItems[5] ?></div>
                </div>

        <?php
            }
        } 
        }   
        }     
        ?>
    </div>
</body>