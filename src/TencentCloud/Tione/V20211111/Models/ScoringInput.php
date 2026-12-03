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
 * 评测调试时，单条数据和相关信息
 *
 * @method string getData() 获取数据集的一条输入
 * @method void setData(string $Data) 设置数据集的一条输入
 * @method array getResponses() 获取该数据的推理结果
 * @method void setResponses(array $Responses) 设置该数据的推理结果
 */
class ScoringInput extends AbstractModel
{
    /**
     * @var string 数据集的一条输入
     */
    public $Data;

    /**
     * @var array 该数据的推理结果
     */
    public $Responses;

    /**
     * @param string $Data 数据集的一条输入
     * @param array $Responses 该数据的推理结果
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
        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }

        if (array_key_exists("Responses",$param) and $param["Responses"] !== null) {
            $this->Responses = $param["Responses"];
        }
    }
}
