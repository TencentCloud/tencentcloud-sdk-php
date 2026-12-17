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
 * AI网关模型单价
 *
 * @method string getModelPriceId() 获取<p>模型单价UUID</p>
 * @method void setModelPriceId(string $ModelPriceId) 设置<p>模型单价UUID</p>
 * @method string getProviderName() 获取<p>模型供应商名称</p>
 * @method void setProviderName(string $ProviderName) 设置<p>模型供应商名称</p>
 * @method string getCustomProviderName() 获取<p>自定义模型供应商名称</p>
 * @method void setCustomProviderName(string $CustomProviderName) 设置<p>自定义模型供应商名称</p>
 * @method string getCustomProviderId() 获取<p>绑定的自定义供应商 ID。未绑定时不返回。</p>
 * @method void setCustomProviderId(string $CustomProviderId) 设置<p>绑定的自定义供应商 ID。未绑定时不返回。</p>
 * @method string getModelName() 获取<p>模型名称</p>
 * @method void setModelName(string $ModelName) 设置<p>模型名称</p>
 * @method string getCurrency() 获取<p>模型单价货币单位</p><p>枚举值：</p><ul><li>CNY： 人民币</li></ul><p>当前仅支持CNY</p>
 * @method void setCurrency(string $Currency) 设置<p>模型单价货币单位</p><p>枚举值：</p><ul><li>CNY： 人民币</li></ul><p>当前仅支持CNY</p>
 * @method string getInputPrice() 获取<p>模型输入单价</p>
 * @method void setInputPrice(string $InputPrice) 设置<p>模型输入单价</p>
 * @method string getOutputPrice() 获取<p>模型输出单价</p>
 * @method void setOutputPrice(string $OutputPrice) 设置<p>模型输出单价</p>
 * @method string getPriceUnit() 获取<p>计价单位支持 Per1KTokens、Per1MTokens、PerSecond、PerMinute、Per1KCharacters、Per10KCharacters、PerImage、PerRequest、PerCredit（按积分），新格式的所有计费项共用目录 PriceUnits 中的一个单位。</p>
 * @method void setPriceUnit(string $PriceUnit) 设置<p>计价单位支持 Per1KTokens、Per1MTokens、PerSecond、PerMinute、Per1KCharacters、Per10KCharacters、PerImage、PerRequest、PerCredit（按积分），新格式的所有计费项共用目录 PriceUnits 中的一个单位。</p>
 * @method string getPriceType() 获取<p>单价类型支持 Fixed、Tiered、TimeBased，多模态计价为 Fixed。</p>
 * @method void setPriceType(string $PriceType) 设置<p>单价类型支持 Fixed、Tiered、TimeBased，多模态计价为 Fixed。</p>
 * @method string getCachedInputPrice() 获取<p>模型命中缓存输入单价</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) 设置<p>模型命中缓存输入单价</p>
 * @method string getCreateTime() 获取<p>模型单价配置创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>模型单价配置创建时间</p>
 * @method string getUpdateTime() 获取<p>模型单价配置更新时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>模型单价配置更新时间</p>
 * @method array getTiers() 获取<p>模型阶梯价配置</p>
 * @method void setTiers(array $Tiers) 设置<p>模型阶梯价配置</p>
 * @method AIGWOfficialModelPriceItem getOfficialPriceStatus() 获取<p>官方当前价格状态</p>
 * @method void setOfficialPriceStatus(AIGWOfficialModelPriceItem $OfficialPriceStatus) 设置<p>官方当前价格状态</p>
 * @method array getExtParams() 获取<p>额外参数</p>
 * @method void setExtParams(array $ExtParams) 设置<p>额外参数</p>
 * @method string getProvider() 获取<p>模型供应商</p>
 * @method void setProvider(string $Provider) 设置<p>模型供应商</p>
 * @method array getTimePeriods() 获取<p>分时段计费单价配置</p>
 * @method void setTimePeriods(array $TimePeriods) 设置<p>分时段计费单价配置</p>
 * @method AIGWModelPriceDefaultPrice getDefaultPrice() 获取<p>分时段计价未命中任何时段时使用的默认价格</p>
 * @method void setDefaultPrice(AIGWModelPriceDefaultPrice $DefaultPrice) 设置<p>分时段计价未命中任何时段时使用的默认价格</p>
 * @method string getSceneType() 获取<p>模型计价场景为 Chat、Embedding、Rerank、Video、ASR、TTS 或 Image。</p>
 * @method void setSceneType(string $SceneType) 设置<p>模型计价场景为 Chat、Embedding、Rerank、Video、ASR、TTS 或 Image。</p>
 * @method string getCatalogId() 获取<p>模型单价绑定的计费目录 ID。</p>
 * @method void setCatalogId(string $CatalogId) 设置<p>模型单价绑定的计费目录 ID。</p>
 * @method integer getCatalogVersion() 获取<p>模型单价绑定的计费目录版本。</p>
 * @method void setCatalogVersion(integer $CatalogVersion) 设置<p>模型单价绑定的计费目录版本。</p>
 * @method array getPriceItems() 获取<p>已配置的计费项及单价，所有计费项共用 PriceUnit。</p>
 * @method void setPriceItems(array $PriceItems) 设置<p>已配置的计费项及单价，所有计费项共用 PriceUnit。</p>
 * @method string getProviderId() 获取<p>供应商 ID，优先返回绑定的自定义供应商 ID，否则返回目录 ID（查不到时省略）。</p>
 * @method void setProviderId(string $ProviderId) 设置<p>供应商 ID，优先返回绑定的自定义供应商 ID，否则返回目录 ID（查不到时省略）。</p>
 */
class AIGWLLMModelPrice extends AbstractModel
{
    /**
     * @var string <p>模型单价UUID</p>
     */
    public $ModelPriceId;

    /**
     * @var string <p>模型供应商名称</p>
     */
    public $ProviderName;

    /**
     * @var string <p>自定义模型供应商名称</p>
     */
    public $CustomProviderName;

    /**
     * @var string <p>绑定的自定义供应商 ID。未绑定时不返回。</p>
     */
    public $CustomProviderId;

    /**
     * @var string <p>模型名称</p>
     */
    public $ModelName;

    /**
     * @var string <p>模型单价货币单位</p><p>枚举值：</p><ul><li>CNY： 人民币</li></ul><p>当前仅支持CNY</p>
     */
    public $Currency;

    /**
     * @var string <p>模型输入单价</p>
     */
    public $InputPrice;

    /**
     * @var string <p>模型输出单价</p>
     */
    public $OutputPrice;

    /**
     * @var string <p>计价单位支持 Per1KTokens、Per1MTokens、PerSecond、PerMinute、Per1KCharacters、Per10KCharacters、PerImage、PerRequest、PerCredit（按积分），新格式的所有计费项共用目录 PriceUnits 中的一个单位。</p>
     */
    public $PriceUnit;

    /**
     * @var string <p>单价类型支持 Fixed、Tiered、TimeBased，多模态计价为 Fixed。</p>
     */
    public $PriceType;

    /**
     * @var string <p>模型命中缓存输入单价</p>
     */
    public $CachedInputPrice;

    /**
     * @var string <p>模型单价配置创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>模型单价配置更新时间</p>
     */
    public $UpdateTime;

    /**
     * @var array <p>模型阶梯价配置</p>
     */
    public $Tiers;

    /**
     * @var AIGWOfficialModelPriceItem <p>官方当前价格状态</p>
     */
    public $OfficialPriceStatus;

    /**
     * @var array <p>额外参数</p>
     */
    public $ExtParams;

    /**
     * @var string <p>模型供应商</p>
     */
    public $Provider;

    /**
     * @var array <p>分时段计费单价配置</p>
     */
    public $TimePeriods;

    /**
     * @var AIGWModelPriceDefaultPrice <p>分时段计价未命中任何时段时使用的默认价格</p>
     */
    public $DefaultPrice;

    /**
     * @var string <p>模型计价场景为 Chat、Embedding、Rerank、Video、ASR、TTS 或 Image。</p>
     */
    public $SceneType;

    /**
     * @var string <p>模型单价绑定的计费目录 ID。</p>
     */
    public $CatalogId;

    /**
     * @var integer <p>模型单价绑定的计费目录版本。</p>
     */
    public $CatalogVersion;

    /**
     * @var array <p>已配置的计费项及单价，所有计费项共用 PriceUnit。</p>
     */
    public $PriceItems;

    /**
     * @var string <p>供应商 ID，优先返回绑定的自定义供应商 ID，否则返回目录 ID（查不到时省略）。</p>
     */
    public $ProviderId;

    /**
     * @param string $ModelPriceId <p>模型单价UUID</p>
     * @param string $ProviderName <p>模型供应商名称</p>
     * @param string $CustomProviderName <p>自定义模型供应商名称</p>
     * @param string $CustomProviderId <p>绑定的自定义供应商 ID。未绑定时不返回。</p>
     * @param string $ModelName <p>模型名称</p>
     * @param string $Currency <p>模型单价货币单位</p><p>枚举值：</p><ul><li>CNY： 人民币</li></ul><p>当前仅支持CNY</p>
     * @param string $InputPrice <p>模型输入单价</p>
     * @param string $OutputPrice <p>模型输出单价</p>
     * @param string $PriceUnit <p>计价单位支持 Per1KTokens、Per1MTokens、PerSecond、PerMinute、Per1KCharacters、Per10KCharacters、PerImage、PerRequest、PerCredit（按积分），新格式的所有计费项共用目录 PriceUnits 中的一个单位。</p>
     * @param string $PriceType <p>单价类型支持 Fixed、Tiered、TimeBased，多模态计价为 Fixed。</p>
     * @param string $CachedInputPrice <p>模型命中缓存输入单价</p>
     * @param string $CreateTime <p>模型单价配置创建时间</p>
     * @param string $UpdateTime <p>模型单价配置更新时间</p>
     * @param array $Tiers <p>模型阶梯价配置</p>
     * @param AIGWOfficialModelPriceItem $OfficialPriceStatus <p>官方当前价格状态</p>
     * @param array $ExtParams <p>额外参数</p>
     * @param string $Provider <p>模型供应商</p>
     * @param array $TimePeriods <p>分时段计费单价配置</p>
     * @param AIGWModelPriceDefaultPrice $DefaultPrice <p>分时段计价未命中任何时段时使用的默认价格</p>
     * @param string $SceneType <p>模型计价场景为 Chat、Embedding、Rerank、Video、ASR、TTS 或 Image。</p>
     * @param string $CatalogId <p>模型单价绑定的计费目录 ID。</p>
     * @param integer $CatalogVersion <p>模型单价绑定的计费目录版本。</p>
     * @param array $PriceItems <p>已配置的计费项及单价，所有计费项共用 PriceUnit。</p>
     * @param string $ProviderId <p>供应商 ID，优先返回绑定的自定义供应商 ID，否则返回目录 ID（查不到时省略）。</p>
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
        if (array_key_exists("ModelPriceId",$param) and $param["ModelPriceId"] !== null) {
            $this->ModelPriceId = $param["ModelPriceId"];
        }

        if (array_key_exists("ProviderName",$param) and $param["ProviderName"] !== null) {
            $this->ProviderName = $param["ProviderName"];
        }

        if (array_key_exists("CustomProviderName",$param) and $param["CustomProviderName"] !== null) {
            $this->CustomProviderName = $param["CustomProviderName"];
        }

        if (array_key_exists("CustomProviderId",$param) and $param["CustomProviderId"] !== null) {
            $this->CustomProviderId = $param["CustomProviderId"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Currency",$param) and $param["Currency"] !== null) {
            $this->Currency = $param["Currency"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
        }

        if (array_key_exists("PriceUnit",$param) and $param["PriceUnit"] !== null) {
            $this->PriceUnit = $param["PriceUnit"];
        }

        if (array_key_exists("PriceType",$param) and $param["PriceType"] !== null) {
            $this->PriceType = $param["PriceType"];
        }

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Tiers",$param) and $param["Tiers"] !== null) {
            $this->Tiers = [];
            foreach ($param["Tiers"] as $key => $value){
                $obj = new AIGWLLMModelPriceTier();
                $obj->deserialize($value);
                array_push($this->Tiers, $obj);
            }
        }

        if (array_key_exists("OfficialPriceStatus",$param) and $param["OfficialPriceStatus"] !== null) {
            $this->OfficialPriceStatus = new AIGWOfficialModelPriceItem();
            $this->OfficialPriceStatus->deserialize($param["OfficialPriceStatus"]);
        }

        if (array_key_exists("ExtParams",$param) and $param["ExtParams"] !== null) {
            $this->ExtParams = [];
            foreach ($param["ExtParams"] as $key => $value){
                $obj = new KeyValue();
                $obj->deserialize($value);
                array_push($this->ExtParams, $obj);
            }
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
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

        if (array_key_exists("SceneType",$param) and $param["SceneType"] !== null) {
            $this->SceneType = $param["SceneType"];
        }

        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
        }

        if (array_key_exists("CatalogVersion",$param) and $param["CatalogVersion"] !== null) {
            $this->CatalogVersion = $param["CatalogVersion"];
        }

        if (array_key_exists("PriceItems",$param) and $param["PriceItems"] !== null) {
            $this->PriceItems = [];
            foreach ($param["PriceItems"] as $key => $value){
                $obj = new AIGWLLMModelPriceBillingItem();
                $obj->deserialize($value);
                array_push($this->PriceItems, $obj);
            }
        }

        if (array_key_exists("ProviderId",$param) and $param["ProviderId"] !== null) {
            $this->ProviderId = $param["ProviderId"];
        }
    }
}
