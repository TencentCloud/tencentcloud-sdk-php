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
 * AIGC 生图任务的SVG用量。
 *
 * @method integer getInputTokens() 获取<p>本次任务输入 Token 数</p>
 * @method void setInputTokens(integer $InputTokens) 设置<p>本次任务输入 Token 数</p>
 * @method string getModel() 获取<p>本次任务使用的模型名称</p>
 * @method void setModel(string $Model) 设置<p>本次任务使用的模型名称</p>
 * @method integer getOutputTokens() 获取<p>本次任务输出 Token 数</p>
 * @method void setOutputTokens(integer $OutputTokens) 设置<p>本次任务输出 Token 数</p>
 * @method integer getReasoningTokens() 获取<p>本次任务思考 Token 数</p>
 * @method void setReasoningTokens(integer $ReasoningTokens) 设置<p>本次任务思考 Token 数</p>
 * @method integer getTotalTokens() 获取<p>本次任务总 Token 数</p>
 * @method void setTotalTokens(integer $TotalTokens) 设置<p>本次任务总 Token 数</p>
 */
class AigcImageTaskSvgUsage extends AbstractModel
{
    /**
     * @var integer <p>本次任务输入 Token 数</p>
     */
    public $InputTokens;

    /**
     * @var string <p>本次任务使用的模型名称</p>
     */
    public $Model;

    /**
     * @var integer <p>本次任务输出 Token 数</p>
     */
    public $OutputTokens;

    /**
     * @var integer <p>本次任务思考 Token 数</p>
     */
    public $ReasoningTokens;

    /**
     * @var integer <p>本次任务总 Token 数</p>
     */
    public $TotalTokens;

    /**
     * @param integer $InputTokens <p>本次任务输入 Token 数</p>
     * @param string $Model <p>本次任务使用的模型名称</p>
     * @param integer $OutputTokens <p>本次任务输出 Token 数</p>
     * @param integer $ReasoningTokens <p>本次任务思考 Token 数</p>
     * @param integer $TotalTokens <p>本次任务总 Token 数</p>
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

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("OutputTokens",$param) and $param["OutputTokens"] !== null) {
            $this->OutputTokens = $param["OutputTokens"];
        }

        if (array_key_exists("ReasoningTokens",$param) and $param["ReasoningTokens"] !== null) {
            $this->ReasoningTokens = $param["ReasoningTokens"];
        }

        if (array_key_exists("TotalTokens",$param) and $param["TotalTokens"] !== null) {
            $this->TotalTokens = $param["TotalTokens"];
        }
    }
}
