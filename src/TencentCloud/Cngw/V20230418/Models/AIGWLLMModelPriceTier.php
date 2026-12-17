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
 * AI网关模型阶梯价
 *
 * @method integer getTierIndex() 获取<p>阶梯价阶梯索引</p><p>取值范围：[1, 5]</p>
 * @method void setTierIndex(integer $TierIndex) 设置<p>阶梯价阶梯索引</p><p>取值范围：[1, 5]</p>
 * @method integer getMinPromptTokens() 获取<p>最小输入Token数</p>
 * @method void setMinPromptTokens(integer $MinPromptTokens) 设置<p>最小输入Token数</p>
 * @method string getInputPrice() 获取<p>模型输入单价</p>
 * @method void setInputPrice(string $InputPrice) 设置<p>模型输入单价</p>
 * @method string getOutputPrice() 获取<p>模型输出单价</p>
 * @method void setOutputPrice(string $OutputPrice) 设置<p>模型输出单价</p>
 * @method integer getMaxPromptTokens() 获取<p>最大输入Token数</p>
 * @method void setMaxPromptTokens(integer $MaxPromptTokens) 设置<p>最大输入Token数</p>
 * @method string getCachedInputPrice() 获取<p>缓存命中模型输入单价</p>
 * @method void setCachedInputPrice(string $CachedInputPrice) 设置<p>缓存命中模型输入单价</p>
 */
class AIGWLLMModelPriceTier extends AbstractModel
{
    /**
     * @var integer <p>阶梯价阶梯索引</p><p>取值范围：[1, 5]</p>
     */
    public $TierIndex;

    /**
     * @var integer <p>最小输入Token数</p>
     */
    public $MinPromptTokens;

    /**
     * @var string <p>模型输入单价</p>
     */
    public $InputPrice;

    /**
     * @var string <p>模型输出单价</p>
     */
    public $OutputPrice;

    /**
     * @var integer <p>最大输入Token数</p>
     */
    public $MaxPromptTokens;

    /**
     * @var string <p>缓存命中模型输入单价</p>
     */
    public $CachedInputPrice;

    /**
     * @param integer $TierIndex <p>阶梯价阶梯索引</p><p>取值范围：[1, 5]</p>
     * @param integer $MinPromptTokens <p>最小输入Token数</p>
     * @param string $InputPrice <p>模型输入单价</p>
     * @param string $OutputPrice <p>模型输出单价</p>
     * @param integer $MaxPromptTokens <p>最大输入Token数</p>
     * @param string $CachedInputPrice <p>缓存命中模型输入单价</p>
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
        if (array_key_exists("TierIndex",$param) and $param["TierIndex"] !== null) {
            $this->TierIndex = $param["TierIndex"];
        }

        if (array_key_exists("MinPromptTokens",$param) and $param["MinPromptTokens"] !== null) {
            $this->MinPromptTokens = $param["MinPromptTokens"];
        }

        if (array_key_exists("InputPrice",$param) and $param["InputPrice"] !== null) {
            $this->InputPrice = $param["InputPrice"];
        }

        if (array_key_exists("OutputPrice",$param) and $param["OutputPrice"] !== null) {
            $this->OutputPrice = $param["OutputPrice"];
        }

        if (array_key_exists("MaxPromptTokens",$param) and $param["MaxPromptTokens"] !== null) {
            $this->MaxPromptTokens = $param["MaxPromptTokens"];
        }

        if (array_key_exists("CachedInputPrice",$param) and $param["CachedInputPrice"] !== null) {
            $this->CachedInputPrice = $param["CachedInputPrice"];
        }
    }
}
