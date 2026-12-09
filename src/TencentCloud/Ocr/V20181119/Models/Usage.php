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
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Token 使用统计
 *
 * @method integer getPromptTokens() 获取<p>输入 Token 数，包含文本 Token 与图像视觉 Token。</p>
 * @method void setPromptTokens(integer $PromptTokens) 设置<p>输入 Token 数，包含文本 Token 与图像视觉 Token。</p>
 * @method integer getCompletionTokens() 获取<p>输出 Token 数，按 OCR 结果 JSON 字符串计算。</p>
 * @method void setCompletionTokens(integer $CompletionTokens) 设置<p>输出 Token 数，按 OCR 结果 JSON 字符串计算。</p>
 * @method integer getTotalTokens() 获取<p>总 Token 数 = PromptTokens + CompletionTokens，作为计费口径。</p>
 * @method void setTotalTokens(integer $TotalTokens) 设置<p>总 Token 数 = PromptTokens + CompletionTokens，作为计费口径。</p>
 */
class Usage extends AbstractModel
{
    /**
     * @var integer <p>输入 Token 数，包含文本 Token 与图像视觉 Token。</p>
     */
    public $PromptTokens;

    /**
     * @var integer <p>输出 Token 数，按 OCR 结果 JSON 字符串计算。</p>
     */
    public $CompletionTokens;

    /**
     * @var integer <p>总 Token 数 = PromptTokens + CompletionTokens，作为计费口径。</p>
     */
    public $TotalTokens;

    /**
     * @param integer $PromptTokens <p>输入 Token 数，包含文本 Token 与图像视觉 Token。</p>
     * @param integer $CompletionTokens <p>输出 Token 数，按 OCR 结果 JSON 字符串计算。</p>
     * @param integer $TotalTokens <p>总 Token 数 = PromptTokens + CompletionTokens，作为计费口径。</p>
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
        if (array_key_exists("PromptTokens",$param) and $param["PromptTokens"] !== null) {
            $this->PromptTokens = $param["PromptTokens"];
        }

        if (array_key_exists("CompletionTokens",$param) and $param["CompletionTokens"] !== null) {
            $this->CompletionTokens = $param["CompletionTokens"];
        }

        if (array_key_exists("TotalTokens",$param) and $param["TotalTokens"] !== null) {
            $this->TotalTokens = $param["TotalTokens"];
        }
    }
}
