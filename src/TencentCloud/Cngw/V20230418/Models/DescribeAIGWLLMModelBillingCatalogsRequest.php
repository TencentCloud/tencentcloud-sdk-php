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
 * DescribeAIGWLLMModelBillingCatalogs请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例ID。</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例ID。</p>
 * @method string getProvider() 获取<p>供应商type，最多64字符。</p>
 * @method void setProvider(string $Provider) 设置<p>供应商type，最多64字符。</p>
 * @method array getSceneTypes() 获取<p>最多6项：Embedding / Rerank / Video / ASR / TTS / Image。</p>
 * @method void setSceneTypes(array $SceneTypes) 设置<p>最多6项：Embedding / Rerank / Video / ASR / TTS / Image。</p>
 * @method string getCatalogId() 获取<p>按目录ID精确筛选，上限64字符，新ID为32位无连字符UUID。</p>
 * @method void setCatalogId(string $CatalogId) 设置<p>按目录ID精确筛选，上限64字符，新ID为32位无连字符UUID。</p>
 * @method string getKeyword() 获取<p>匹配模型ID及目录模型展示名，最多128字符。</p>
 * @method void setKeyword(string $Keyword) 设置<p>匹配模型ID及目录模型展示名，最多128字符。</p>
 * @method integer getLimit() 获取<p>每页条数，默认20，最大200。</p>
 * @method void setLimit(integer $Limit) 设置<p>每页条数，默认20，最大200。</p>
 * @method integer getOffset() 获取<p>分页偏移量，默认0。</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量，默认0。</p>
 */
class DescribeAIGWLLMModelBillingCatalogsRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例ID。</p>
     */
    public $GatewayId;

    /**
     * @var string <p>供应商type，最多64字符。</p>
     */
    public $Provider;

    /**
     * @var array <p>最多6项：Embedding / Rerank / Video / ASR / TTS / Image。</p>
     */
    public $SceneTypes;

    /**
     * @var string <p>按目录ID精确筛选，上限64字符，新ID为32位无连字符UUID。</p>
     */
    public $CatalogId;

    /**
     * @var string <p>匹配模型ID及目录模型展示名，最多128字符。</p>
     */
    public $Keyword;

    /**
     * @var integer <p>每页条数，默认20，最大200。</p>
     */
    public $Limit;

    /**
     * @var integer <p>分页偏移量，默认0。</p>
     */
    public $Offset;

    /**
     * @param string $GatewayId <p>网关实例ID。</p>
     * @param string $Provider <p>供应商type，最多64字符。</p>
     * @param array $SceneTypes <p>最多6项：Embedding / Rerank / Video / ASR / TTS / Image。</p>
     * @param string $CatalogId <p>按目录ID精确筛选，上限64字符，新ID为32位无连字符UUID。</p>
     * @param string $Keyword <p>匹配模型ID及目录模型展示名，最多128字符。</p>
     * @param integer $Limit <p>每页条数，默认20，最大200。</p>
     * @param integer $Offset <p>分页偏移量，默认0。</p>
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

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }

        if (array_key_exists("SceneTypes",$param) and $param["SceneTypes"] !== null) {
            $this->SceneTypes = $param["SceneTypes"];
        }

        if (array_key_exists("CatalogId",$param) and $param["CatalogId"] !== null) {
            $this->CatalogId = $param["CatalogId"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }
    }
}
