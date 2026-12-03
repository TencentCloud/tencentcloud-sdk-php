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
 * 调试推理结果
 *
 * @method string getStatus() 获取推理状态
 * @method void setStatus(string $Status) 设置推理状态
 * @method string getError() 获取推理错误信息
 * @method void setError(string $Error) 设置推理错误信息
 * @method array getResponses() 获取待评测模型的回答，JSON字符串列表
 * @method void setResponses(array $Responses) 设置待评测模型的回答，JSON字符串列表
 */
class AdjustmentInferenceResult extends AbstractModel
{
    /**
     * @var string 推理状态
     */
    public $Status;

    /**
     * @var string 推理错误信息
     */
    public $Error;

    /**
     * @var array 待评测模型的回答，JSON字符串列表
     */
    public $Responses;

    /**
     * @param string $Status 推理状态
     * @param string $Error 推理错误信息
     * @param array $Responses 待评测模型的回答，JSON字符串列表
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
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Error",$param) and $param["Error"] !== null) {
            $this->Error = $param["Error"];
        }

        if (array_key_exists("Responses",$param) and $param["Responses"] !== null) {
            $this->Responses = $param["Responses"];
        }
    }
}
