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
 * 缓存配置信息汇总
 *
 * @method integer getEnabledCount() 获取<p>启用的总数</p>
 * @method void setEnabledCount(integer $EnabledCount) 设置<p>启用的总数</p>
 * @method integer getExactCacheCount() 获取<p>精确缓存数量</p>
 * @method void setExactCacheCount(integer $ExactCacheCount) 设置<p>精确缓存数量</p>
 * @method integer getSemanticCacheCount() 获取<p>语义缓存数量</p>
 * @method void setSemanticCacheCount(integer $SemanticCacheCount) 设置<p>语义缓存数量</p>
 * @method integer getTotalCount() 获取<p>缓存配置总数</p>
 * @method void setTotalCount(integer $TotalCount) 设置<p>缓存配置总数</p>
 */
class AIGWLLMCacheConfigStatistics extends AbstractModel
{
    /**
     * @var integer <p>启用的总数</p>
     */
    public $EnabledCount;

    /**
     * @var integer <p>精确缓存数量</p>
     */
    public $ExactCacheCount;

    /**
     * @var integer <p>语义缓存数量</p>
     */
    public $SemanticCacheCount;

    /**
     * @var integer <p>缓存配置总数</p>
     */
    public $TotalCount;

    /**
     * @param integer $EnabledCount <p>启用的总数</p>
     * @param integer $ExactCacheCount <p>精确缓存数量</p>
     * @param integer $SemanticCacheCount <p>语义缓存数量</p>
     * @param integer $TotalCount <p>缓存配置总数</p>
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
        if (array_key_exists("EnabledCount",$param) and $param["EnabledCount"] !== null) {
            $this->EnabledCount = $param["EnabledCount"];
        }

        if (array_key_exists("ExactCacheCount",$param) and $param["ExactCacheCount"] !== null) {
            $this->ExactCacheCount = $param["ExactCacheCount"];
        }

        if (array_key_exists("SemanticCacheCount",$param) and $param["SemanticCacheCount"] !== null) {
            $this->SemanticCacheCount = $param["SemanticCacheCount"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
