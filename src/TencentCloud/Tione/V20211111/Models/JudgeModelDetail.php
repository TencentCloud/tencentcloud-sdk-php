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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 裁判模型打分详情
 *
 * @method string getPrompt() 获取Prompt输入
 * @method void setPrompt(string $Prompt) 设置Prompt输入
 * @method string getResponse() 获取对应需求单区域3节点1的“模型评价”
 * @method void setResponse(string $Response) 设置对应需求单区域3节点1的“模型评价”
 * @method string getError() 获取错误信息
 * @method void setError(string $Error) 设置错误信息
 * @method string getJudgeName() 获取裁判模型名称
 * @method void setJudgeName(string $JudgeName) 设置裁判模型名称
 */
class JudgeModelDetail extends AbstractModel
{
    /**
     * @var string Prompt输入
     */
    public $Prompt;

    /**
     * @var string 对应需求单区域3节点1的“模型评价”
     */
    public $Response;

    /**
     * @var string 错误信息
     */
    public $Error;

    /**
     * @var string 裁判模型名称
     */
    public $JudgeName;

    /**
     * @param string $Prompt Prompt输入
     * @param string $Response 对应需求单区域3节点1的“模型评价”
     * @param string $Error 错误信息
     * @param string $JudgeName 裁判模型名称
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
        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("Response",$param) and $param["Response"] !== null) {
            $this->Response = $param["Response"];
        }

        if (array_key_exists("Error",$param) and $param["Error"] !== null) {
            $this->Error = $param["Error"];
        }

        if (array_key_exists("JudgeName",$param) and $param["JudgeName"] !== null) {
            $this->JudgeName = $param["JudgeName"];
        }
    }
}
