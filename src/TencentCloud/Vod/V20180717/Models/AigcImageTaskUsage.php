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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AIGC 生图任务的用量。
 *
 * @method integer getInputTextTokens() 获取<p>输入文本的 Token 数目。</p>
 * @method void setInputTextTokens(integer $InputTextTokens) 设置<p>输入文本的 Token 数目。</p>
 * @method integer getInputImageTokens() 获取<p>输入图片的 Token 数目</p>
 * @method void setInputImageTokens(integer $InputImageTokens) 设置<p>输入图片的 Token 数目</p>
 * @method integer getOutputImageTokens() 获取<p>输出图片的 Token 数目</p>
 * @method void setOutputImageTokens(integer $OutputImageTokens) 设置<p>输出图片的 Token 数目</p>
 */
class AigcImageTaskUsage extends AbstractModel
{
    /**
     * @var integer <p>输入文本的 Token 数目。</p>
     */
    public $InputTextTokens;

    /**
     * @var integer <p>输入图片的 Token 数目</p>
     */
    public $InputImageTokens;

    /**
     * @var integer <p>输出图片的 Token 数目</p>
     */
    public $OutputImageTokens;

    /**
     * @param integer $InputTextTokens <p>输入文本的 Token 数目。</p>
     * @param integer $InputImageTokens <p>输入图片的 Token 数目</p>
     * @param integer $OutputImageTokens <p>输出图片的 Token 数目</p>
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
        if (array_key_exists("InputTextTokens",$param) and $param["InputTextTokens"] !== null) {
            $this->InputTextTokens = $param["InputTextTokens"];
        }

        if (array_key_exists("InputImageTokens",$param) and $param["InputImageTokens"] !== null) {
            $this->InputImageTokens = $param["InputImageTokens"];
        }

        if (array_key_exists("OutputImageTokens",$param) and $param["OutputImageTokens"] !== null) {
            $this->OutputImageTokens = $param["OutputImageTokens"];
        }
    }
}
