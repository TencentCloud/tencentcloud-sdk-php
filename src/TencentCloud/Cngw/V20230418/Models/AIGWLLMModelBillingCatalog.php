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
 * 已启用且当前网关版本支持的多模态模型计费目录。
 *
 * @method string getCatalogId() 获取目录稳定ID，新ID为32位无连字符UUID，客户端使用返回值。
 * @method void setCatalogId(string $CatalogId) 设置目录稳定ID，新ID为32位无连字符UUID，客户端使用返回值。
 * @method integer getCatalogVersion() 获取目录版本，保存单价时原样提交。
 * @method void setCatalogVersion(integer $CatalogVersion) 设置目录版本，保存单价时原样提交。
 * @method string getProvider() 获取供应商type标识。
 * @method void setProvider(string $Provider) 设置供应商type标识。
 * @method string getModelName() 获取模型ID。
 * @method void setModelName(string $ModelName) 设置模型ID。
 * @method string getDisplayName() 获取目录模型展示名。
 * @method void setDisplayName(string $DisplayName) 设置目录模型展示名。
 * @method string getSceneType() 获取非Chat场景：Embedding / Rerank / Video / ASR / TTS / Image。
 * @method void setSceneType(string $SceneType) 设置非Chat场景：Embedding / Rerank / Video / ASR / TTS / Image。
 * @method array getPriceUnits() 获取可选计价单位数组，非空且不重复，仅包含同量纲已适配单位；创建单价选择一个PriceUnit提交。
 * @method void setPriceUnits(array $PriceUnits) 设置可选计价单位数组，非空且不重复，仅包含同量纲已适配单位；创建单价选择一个PriceUnit提交。
 * @method array getSupportedOperations() 获取操作展示信息，不参与计费选择。
 * @method void setSupportedOperations(array $SupportedOperations) 设置操作展示信息，不参与计费选择。
 * @method array getPriceItemDefinitions() 获取固定计费项定义，不返回Unit、Metric或Conditions。
 * @method void setPriceItemDefinitions(array $PriceItemDefinitions) 设置固定计费项定义，不返回Unit、Metric或Conditions。
 * @method string getMinGatewayVersion() 获取最低网关版本，本期多模态计价至少为3.9.9。
 * @method void setMinGatewayVersion(string $MinGatewayVersion) 设置最低网关版本，本期多模态计价至少为3.9.9。
 * @method boolean getAvailable() 获取目录是否可用，当前只返回可用项。
 * @method void setAvailable(boolean $Available) 设置目录是否可用，当前只返回可用项。
 * @method string getUnavailableReason() 获取不可用原因；当前会过滤不可用目录，此字段通常省略。
 * @method void setUnavailableReason(string $UnavailableReason) 设置不可用原因；当前会过滤不可用目录，此字段通常省略。
 */
class AIGWLLMModelBillingCatalog extends AbstractModel
{
    /**
     * @var string 目录稳定ID，新ID为32位无连字符UUID，客户端使用返回值。
     */
    public $CatalogId;

    /**
     * @var integer 目录版本，保存单价时原样提交。
     */
    public $CatalogVersion;

    /**
     * @var string 供应商type标识。
     */
    public $Provider;

    /**
     * @var string 模型ID。
     */
    public $ModelName;

    /**
     * @var string 目录模型展示名。
     */
    public $DisplayName;

    /**
     * @var string 非Chat场景：Embedding / Rerank / Video / ASR / TTS / Image。
     */
    public $SceneType;

    /**
     * @var array 可选计价单位数组，非空且不重复，仅包含同量纲已适配单位；创建单价选择一个PriceUnit提交。
     */
    public $PriceUnits;

    /**
     * @var array 操作展示信息，不参与计费选择。
     */
    public $SupportedOperations;

    /**
     * @var array 固定计费项定义，不返回Unit、Metric或Conditions。
     */
    public $PriceItemDefinitions;

    /**
     * @var string 最低网关版本，本期多模态计价至少为3.9.9。
     */
    public $MinGatewayVersion;

    /**
     * @var boolean 目录是否可用，当前只返回可用项。
     */
    public $Available;

    /**
     * @var string 不可用原因；当前会过滤不可用目录，此字段通常省略。
     */
    public $UnavailableReason;

    /**
     * @param string $CatalogId 目录稳定ID，新ID为32位无连字符UUID，客户端使用返回值。
     * @param integer $CatalogVersion 目录版本，保存单价时原样提交。
     * @param string $Provider 供应商type标识。
     * @param string $ModelName 模型ID。
     * @param string $DisplayName 目录模型展示名。
     * @param string $SceneType 非Chat场景：Embedding / Rerank / Video / ASR / TTS / Image。
     * @param array $PriceUnits 可选计价单位数组，非空且不重复，仅包含同量纲已适配单位；创建单价选择一个PriceUnit提交。
     * @param array $SupportedOperations 操作展示信息，不参与计费选择。
     * @param array $PriceItemDefinitions 固定计费项定义，不返回Unit、Metric或Conditions。
     * @param string $MinGatewayVersion 最低网关版本，本期多模态计价至少为3.9.9。
     * @param boolean $Available 目录是否可用，当前只返回可用项。
     * @param string $UnavailableReason 不可用原因；当前会过滤不可用目录，此字段通常省略。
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
        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
        }

        if (array_key_exists("CatalogVersion",$param) and $param["CatalogVersion"] !== null) {
            $this->CatalogVersion = $param["CatalogVersion"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("SceneType",$param) and $param["SceneType"] !== null) {
            $this->SceneType = $param["SceneType"];
        }

        if (array_key_exists("PriceUnits",$param) and $param["PriceUnits"] !== null) {
            $this->PriceUnits = $param["PriceUnits"];
        }

        if (array_key_exists("SupportedOperations",$param) and $param["SupportedOperations"] !== null) {
            $this->SupportedOperations = $param["SupportedOperations"];
        }

        if (array_key_exists("PriceItemDefinitions",$param) and $param["PriceItemDefinitions"] !== null) {
            $this->PriceItemDefinitions = [];
            foreach ($param["PriceItemDefinitions"] as $key => $value){
                $obj = new AIGWLLMModelBillingItemDefinition();
                $obj->deserialize($value);
                array_push($this->PriceItemDefinitions, $obj);
            }
        }

        if (array_key_exists("MinGatewayVersion",$param) and $param["MinGatewayVersion"] !== null) {
            $this->MinGatewayVersion = $param["MinGatewayVersion"];
        }

        if (array_key_exists("Available",$param) and $param["Available"] !== null) {
            $this->Available = $param["Available"];
        }

        if (array_key_exists("UnavailableReason",$param) and $param["UnavailableReason"] !== null) {
            $this->UnavailableReason = $param["UnavailableReason"];
        }
    }
}
