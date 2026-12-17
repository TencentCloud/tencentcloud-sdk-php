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
 * ModifyCloudNativeAPIGatewayLLMModelPrice请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例Id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例Id</p>
 * @method integer getId() 获取<p>模型单价配置Id</p>
 * @method void setId(integer $Id) 设置<p>模型单价配置Id</p>
 * @method string getModelPriceId() 获取<p>模型单价配置UUID</p>
 * @method void setModelPriceId(string $ModelPriceId) 设置<p>模型单价配置UUID</p>
 * @method string getInputPrice() 获取<p>模型输入单价</p>
 * @method void setInputPrice(string $InputPrice) 设置<p>模型输入单价</p>
 * @method string getOutputPrice() 获取<p>模型输出单价</p>
 * @method void setOutputPrice(string $OutputPrice) 设置<p>模型输出单价</p>
 * @method string getPriceType() 获取<p>单价类型支持 Fixed、Tiered、TimeBased，多模态计价仅支持 Fixed。</p>
 * @method void setPriceType(string $PriceType) 设置<p>单价类型支持 Fixed、Tiered、TimeBased，多模态计价仅支持 Fixed。</p>
 * @method string getPriceUnit() 获取<p>计价单位支持 Per1KTokens、Per1MTokens、PerSecond、PerMinute、Per1KCharacters、Per10KCharacters、PerImage、PerRequest、PerCredit（按积分），新格式的所有计费项共用目录 PriceUnits 中的一个单位。</p>
 * @method void setPriceUnit(string $PriceUnit) 设置<p>计价单位支持 Per1KTokens、Per1MTokens、PerSecond、PerMinute、Per1KCharacters、Per10KCharacters、PerImage、PerRequest、PerCredit（按积分），新格式的所有计费项共用目录 PriceUnits 中的一个单位。</p>
 * @method string getCurrency() 获取<p>货币单位，当前只支持CNY</p><p>枚举值：</p><ul><li>CNY： 人民币</li></ul>
 * @method void setCurrency(string $Currency) 设置<p>货币单位，当前只支持CNY</p><p>枚举值：</p><ul><li>CNY： 人民币</li></ul>
 * @method string getCachedInputPrice() 获取<p>模型命中缓存输入单价</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) 设置<p>模型命中缓存输入单价</p>
 * @method array getTiers() 获取<p>模型阶梯价配置</p>
 * @method void setTiers(array $Tiers) 设置<p>模型阶梯价配置</p>
 * @method string getProvider() 获取<p>模型供应商type</p>
 * @method void setProvider(string $Provider) 设置<p>模型供应商type</p>
 * @method string getModelName() 获取<p>模型名称</p>
 * @method void setModelName(string $ModelName) 设置<p>模型名称</p>
 * @method string getCustomProviderName() 获取<p>自定义模型供应商名称</p>
 * @method void setCustomProviderName(string $CustomProviderName) 设置<p>自定义模型供应商名称</p>
 * @method string getCustomProviderId() 获取<p>自定义供应商 ID。只有 provider- 前缀才绑定；不传或空串表示不绑定。其他取值忽略，不落库、不下发。</p>
 * @method void setCustomProviderId(string $CustomProviderId) 设置<p>自定义供应商 ID。只有 provider- 前缀才绑定；不传或空串表示不绑定。其他取值忽略，不落库、不下发。</p>
 * @method array getExtParams() 获取<p>额外信息列表</p>
 * @method void setExtParams(array $ExtParams) 设置<p>额外信息列表</p>
 * @method array getTimePeriods() 获取<p>分时段计费单价配置</p>
 * @method void setTimePeriods(array $TimePeriods) 设置<p>分时段计费单价配置</p>
 * @method AIGWModelPriceDefaultPrice getDefaultPrice() 获取<p>分时段计费为命中任一时段时的默认单价</p>
 * @method void setDefaultPrice(AIGWModelPriceDefaultPrice $DefaultPrice) 设置<p>分时段计费为命中任一时段时的默认单价</p>
 * @method string getSceneType() 获取<p>已有多模态单价的模型场景，传入时须与原值一致。</p>
 * @method void setSceneType(string $SceneType) 设置<p>已有多模态单价的模型场景，传入时须与原值一致。</p>
 * @method string getCatalogId() 获取<p>已有多模态单价绑定的目录 ID，传入时须与原值一致。</p>
 * @method void setCatalogId(string $CatalogId) 设置<p>已有多模态单价绑定的目录 ID，传入时须与原值一致。</p>
 * @method integer getCatalogVersion() 获取<p>已有多模态单价绑定的目录版本，传入时须与原值一致。</p>
 * @method void setCatalogVersion(integer $CatalogVersion) 设置<p>已有多模态单价绑定的目录版本，传入时须与原值一致。</p>
 * @method array getPriceItems() 获取<p>传入时用 1 至 256 个目录计费项完整替换原列表，序列化后最多 65535 字节。</p>
 * @method void setPriceItems(array $PriceItems) 设置<p>传入时用 1 至 256 个目录计费项完整替换原列表，序列化后最多 65535 字节。</p>
 */
class ModifyCloudNativeAPIGatewayLLMModelPriceRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例Id</p>
     */
    public $GatewayId;

    /**
     * @var integer <p>模型单价配置Id</p>
     * @deprecated
     */
    public $Id;

    /**
     * @var string <p>模型单价配置UUID</p>
     */
    public $ModelPriceId;

    /**
     * @var string <p>模型输入单价</p>
     */
    public $InputPrice;

    /**
     * @var string <p>模型输出单价</p>
     */
    public $OutputPrice;

    /**
     * @var string <p>单价类型支持 Fixed、Tiered、TimeBased，多模态计价仅支持 Fixed。</p>
     */
    public $PriceType;

    /**
     * @var string <p>计价单位支持 Per1KTokens、Per1MTokens、PerSecond、PerMinute、Per1KCharacters、Per10KCharacters、PerImage、PerRequest、PerCredit（按积分），新格式的所有计费项共用目录 PriceUnits 中的一个单位。</p>
     */
    public $PriceUnit;

    /**
     * @var string <p>货币单位，当前只支持CNY</p><p>枚举值：</p><ul><li>CNY： 人民币</li></ul>
     */
    public $Currency;

    /**
     * @var string <p>模型命中缓存输入单价</p>
     */
    public $CachedInputPrice;

    /**
     * @var array <p>模型阶梯价配置</p>
     */
    public $Tiers;

    /**
     * @var string <p>模型供应商type</p>
     */
    public $Provider;

    /**
     * @var string <p>模型名称</p>
     */
    public $ModelName;

    /**
     * @var string <p>自定义模型供应商名称</p>
     */
    public $CustomProviderName;

    /**
     * @var string <p>自定义供应商 ID。只有 provider- 前缀才绑定；不传或空串表示不绑定。其他取值忽略，不落库、不下发。</p>
     */
    public $CustomProviderId;

    /**
     * @var array <p>额外信息列表</p>
     */
    public $ExtParams;

    /**
     * @var array <p>分时段计费单价配置</p>
     */
    public $TimePeriods;

    /**
     * @var AIGWModelPriceDefaultPrice <p>分时段计费为命中任一时段时的默认单价</p>
     */
    public $DefaultPrice;

    /**
     * @var string <p>已有多模态单价的模型场景，传入时须与原值一致。</p>
     */
    public $SceneType;

    /**
     * @var string <p>已有多模态单价绑定的目录 ID，传入时须与原值一致。</p>
     */
    public $CatalogId;

    /**
     * @var integer <p>已有多模态单价绑定的目录版本，传入时须与原值一致。</p>
     */
    public $CatalogVersion;

    /**
     * @var array <p>传入时用 1 至 256 个目录计费项完整替换原列表，序列化后最多 65535 字节。</p>
     */
    public $PriceItems;

    /**
     * @param string $GatewayId <p>网关实例Id</p>
     * @param integer $Id <p>模型单价配置Id</p>
     * @param string $ModelPriceId <p>模型单价配置UUID</p>
     * @param string $InputPrice <p>模型输入单价</p>
     * @param string $OutputPrice <p>模型输出单价</p>
     * @param string $PriceType <p>单价类型支持 Fixed、Tiered、TimeBased，多模态计价仅支持 Fixed。</p>
     * @param string $PriceUnit <p>计价单位支持 Per1KTokens、Per1MTokens、PerSecond、PerMinute、Per1KCharacters、Per10KCharacters、PerImage、PerRequest、PerCredit（按积分），新格式的所有计费项共用目录 PriceUnits 中的一个单位。</p>
     * @param string $Currency <p>货币单位，当前只支持CNY</p><p>枚举值：</p><ul><li>CNY： 人民币</li></ul>
     * @param string $CachedInputPrice <p>模型命中缓存输入单价</p>
     * @param array $Tiers <p>模型阶梯价配置</p>
     * @param string $Provider <p>模型供应商type</p>
     * @param string $ModelName <p>模型名称</p>
     * @param string $CustomProviderName <p>自定义模型供应商名称</p>
     * @param string $CustomProviderId <p>自定义供应商 ID。只有 provider- 前缀才绑定；不传或空串表示不绑定。其他取值忽略，不落库、不下发。</p>
     * @param array $ExtParams <p>额外信息列表</p>
     * @param array $TimePeriods <p>分时段计费单价配置</p>
     * @param AIGWModelPriceDefaultPrice $DefaultPrice <p>分时段计费为命中任一时段时的默认单价</p>
     * @param string $SceneType <p>已有多模态单价的模型场景，传入时须与原值一致。</p>
     * @param string $CatalogId <p>已有多模态单价绑定的目录 ID，传入时须与原值一致。</p>
     * @param integer $CatalogVersion <p>已有多模态单价绑定的目录版本，传入时须与原值一致。</p>
     * @param array $PriceItems <p>传入时用 1 至 256 个目录计费项完整替换原列表，序列化后最多 65535 字节。</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ModelPriceId",$param) and $param["ModelPriceId"] !== null) {
            $this->ModelPriceId = $param["ModelPriceId"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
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

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }

        if (array_key_exists("Tiers",$param) and $param["Tiers"] !== null) {
            $this->Tiers = [];
            foreach ($param["Tiers"] as $key => $value){
                $obj = new AIGWLLMModelPriceTier();
                $obj->deserialize($value);
                array_push($this->Tiers, $obj);
            }
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("CustomProviderName",$param) and $param["CustomProviderName"] !== null) {
            $this->CustomProviderName = $param["CustomProviderName"];
        }

        if (array_key_exists("CustomProviderId",$param) and $param["CustomProviderId"] !== null) {
            $this->CustomProviderId = $param["CustomProviderId"];
        }

        if (array_key_exists("ExtParams",$param) and $param["ExtParams"] !== null) {
            $this->ExtParams = [];
            foreach ($param["ExtParams"] as $key => $value){
                $obj = new KeyValue();
                $obj->deserialize($value);
                array_push($this->ExtParams, $obj);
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
    }
}
