<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AI网关模型官方价格结构
 *
 * @method string getPriceType() 获取<p>单价类型</p><p>枚举值：</p><ul><li>Fixed： 固定价</li><li>Tiered： 阶梯价</li></ul>
 * @method void setPriceType(string $PriceType) 设置<p>单价类型</p><p>枚举值：</p><ul><li>Fixed： 固定价</li><li>Tiered： 阶梯价</li></ul>
 * @method string getPriceUnit() 获取<p>单价计量单位</p><p>枚举值：</p><ul><li>Per1KTokens： 每1千Tokens</li><li>Per1MTokens： 每1百万Tokens</li></ul>
 * @method void setPriceUnit(string $PriceUnit) 设置<p>单价计量单位</p><p>枚举值：</p><ul><li>Per1KTokens： 每1千Tokens</li><li>Per1MTokens： 每1百万Tokens</li></ul>
 * @method string getCurrency() 获取<p>货币单位</p><p>枚举值：</p><ul><li>CNY： 人民币元</li></ul><p>当前仅支持CNY</p>
 * @method void setCurrency(string $Currency) 设置<p>货币单位</p><p>枚举值：</p><ul><li>CNY： 人民币元</li></ul><p>当前仅支持CNY</p>
 * @method string getInputPrice() 获取<p>模型输入单价</p>
 * @method void setInputPrice(string $InputPrice) 设置<p>模型输入单价</p>
 * @method string getCachedInputPrice() 获取<p>缓存命中模型输入单价</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) 设置<p>缓存命中模型输入单价</p>
 * @method string getOutputPrice() 获取<p>模型输出单价</p>
 * @method void setOutputPrice(string $OutputPrice) 设置<p>模型输出单价</p>
 * @method array getTiers() 获取<p>阶梯价配置</p>
 * @method void setTiers(array $Tiers) 设置<p>阶梯价配置</p>
 * @method array getTimePeriods() 获取<p>分时段计费单价配置</p>
 * @method void setTimePeriods(array $TimePeriods) 设置<p>分时段计费单价配置</p>
 * @method AIGWModelPriceDefaultPrice getDefaultPrice() 获取<p>分时段计价未命中任何时段时使用的默认价格</p>
 * @method void setDefaultPrice(AIGWModelPriceDefaultPrice $DefaultPrice) 设置<p>分时段计价未命中任何时段时使用的默认价格</p>
 */
class AIGWOfficialModelPriceItem extends AbstractModel
{
    /**
     * @var string <p>单价类型</p><p>枚举值：</p><ul><li>Fixed： 固定价</li><li>Tiered： 阶梯价</li></ul>
     */
    public $PriceType;

    /**
     * @var string <p>单价计量单位</p><p>枚举值：</p><ul><li>Per1KTokens： 每1千Tokens</li><li>Per1MTokens： 每1百万Tokens</li></ul>
     */
    public $PriceUnit;

    /**
     * @var string <p>货币单位</p><p>枚举值：</p><ul><li>CNY： 人民币元</li></ul><p>当前仅支持CNY</p>
     */
    public $Currency;

    /**
     * @var string <p>模型输入单价</p>
     */
    public $InputPrice;

    /**
     * @var string <p>缓存命中模型输入单价</p>
     */
    public $CachedInputPrice;

    /**
     * @var string <p>模型输出单价</p>
     */
    public $OutputPrice;

    /**
     * @var array <p>阶梯价配置</p>
     */
    public $Tiers;

    /**
     * @var array <p>分时段计费单价配置</p>
     */
    public $TimePeriods;

    /**
     * @var AIGWModelPriceDefaultPrice <p>分时段计价未命中任何时段时使用的默认价格</p>
     */
    public $DefaultPrice;

    /**
     * @param string $PriceType <p>单价类型</p><p>枚举值：</p><ul><li>Fixed： 固定价</li><li>Tiered： 阶梯价</li></ul>
     * @param string $PriceUnit <p>单价计量单位</p><p>枚举值：</p><ul><li>Per1KTokens： 每1千Tokens</li><li>Per1MTokens： 每1百万Tokens</li></ul>
     * @param string $Currency <p>货币单位</p><p>枚举值：</p><ul><li>CNY： 人民币元</li></ul><p>当前仅支持CNY</p>
     * @param string $InputPrice <p>模型输入单价</p>
     * @param string $CachedInputPrice <p>缓存命中模型输入单价</p>
     * @param string $OutputPrice <p>模型输出单价</p>
     * @param array $Tiers <p>阶梯价配置</p>
     * @param array $TimePeriods <p>分时段计费单价配置</p>
     * @param AIGWModelPriceDefaultPrice $DefaultPrice <p>分时段计价未命中任何时段时使用的默认价格</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("PriceType",$param) and $param["PriceType"] !== null) {
            $this->PriceType = $param["PriceType"];
        }

        if (array_key_exists("PriceUnit",$param) and $param["PriceUnit"] !== null) {
            $this->PriceUnit = $param["PriceUnit"];
        }

        if (array_key_exists("Currency",$param) and $param["Currency"] !== null) {
            $this->Currency = $param["Currency"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
        }

        if (array_key_exists("Tiers",$param) and $param["Tiers"] !== null) {
            $this->Tiers = [];
            foreach ($param["Tiers"] as $key => $value){
                $obj = new AIGWLLMModelPriceTier();
                $obj->deserialize($value);
                array_push($this->Tiers, $obj);
            }
        }

        if (array_key_exists("TimePeriods",$param) and $param["TimePeriods"] !== null) {
            $this->TimePeriods = [];
            foreach ($param["TimePeriods"] as $key => $value){
                $obj = new AIGWModelPriceTimePeriodItem();
                $obj->deserialize($value);
                array_push($this->TimePeriods, $obj);
            }
        }

        if (array_key_exists("DefaultPrice",$param) and $param["DefaultPrice"] !== null) {
            $this->DefaultPrice = new AIGWModelPriceDefaultPrice();
            $this->DefaultPrice->deserialize($param["DefaultPrice"]);
        }
    }
}
