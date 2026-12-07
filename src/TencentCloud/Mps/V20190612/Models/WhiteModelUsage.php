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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 白模用量汇总
 *
 * @method integer getInputTokens() 获取<p>上下文输入累计</p>
 * @method void setInputTokens(integer $InputTokens) 设置<p>上下文输入累计</p>
 * @method integer getCachedReadTokens() 获取<p>原始输入里命中缓存的部分（input_tokens 的子集）</p>
 * @method void setCachedReadTokens(integer $CachedReadTokens) 设置<p>原始输入里命中缓存的部分（input_tokens 的子集）</p>
 * @method integer getCacheWriteTokens() 获取<p>新写入缓存的部分（input_tokens 的子集）</p>
 * @method void setCacheWriteTokens(integer $CacheWriteTokens) 设置<p>新写入缓存的部分（input_tokens 的子集）</p>
 * @method integer getOutputTokens() 获取<p>模型输出累计</p>
 * @method void setOutputTokens(integer $OutputTokens) 设置<p>模型输出累计</p>
 * @method integer getTotalTokens() 获取<p>总的上下文累计</p>
 * @method void setTotalTokens(integer $TotalTokens) 设置<p>总的上下文累计</p>
 */
class WhiteModelUsage extends AbstractModel
{
    /**
     * @var integer <p>上下文输入累计</p>
     */
    public $InputTokens;

    /**
     * @var integer <p>原始输入里命中缓存的部分（input_tokens 的子集）</p>
     */
    public $CachedReadTokens;

    /**
     * @var integer <p>新写入缓存的部分（input_tokens 的子集）</p>
     */
    public $CacheWriteTokens;

    /**
     * @var integer <p>模型输出累计</p>
     */
    public $OutputTokens;

    /**
     * @var integer <p>总的上下文累计</p>
     */
    public $TotalTokens;

    /**
     * @param integer $InputTokens <p>上下文输入累计</p>
     * @param integer $CachedReadTokens <p>原始输入里命中缓存的部分（input_tokens 的子集）</p>
     * @param integer $CacheWriteTokens <p>新写入缓存的部分（input_tokens 的子集）</p>
     * @param integer $OutputTokens <p>模型输出累计</p>
     * @param integer $TotalTokens <p>总的上下文累计</p>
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
        if (array_key_exists("InputTokens",$param) and $param["InputTokens"] !== null) {
            $this->InputTokens = $param["InputTokens"];
        }

        if (array_key_exists("CachedReadTokens",$param) and $param["CachedReadTokens"] !== null) {
            $this->CachedReadTokens = $param["CachedReadTokens"];
        }

        if (array_key_exists("CacheWriteTokens",$param) and $param["CacheWriteTokens"] !== null) {
            $this->CacheWriteTokens = $param["CacheWriteTokens"];
        }

        if (array_key_exists("OutputTokens",$param) and $param["OutputTokens"] !== null) {
            $this->OutputTokens = $param["OutputTokens"];
        }

        if (array_key_exists("TotalTokens",$param) and $param["TotalTokens"] !== null) {
            $this->TotalTokens = $param["TotalTokens"];
        }
    }
}
