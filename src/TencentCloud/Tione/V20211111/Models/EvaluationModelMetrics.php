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
 * 评测任务相关的评测指标
 *
 * @method array getModelMetrics() 获取评测任务相关的评测指标
 * @method void setModelMetrics(array $ModelMetrics) 设置评测任务相关的评测指标
 */
class EvaluationModelMetrics extends AbstractModel
{
    /**
     * @var array 评测任务相关的评测指标
     */
    public $ModelMetrics;

    /**
     * @param array $ModelMetrics 评测任务相关的评测指标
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
        if (array_key_exists("ModelMetrics",$param) and $param["ModelMetrics"] !== null) {
            $this->ModelMetrics = [];
            foreach ($param["ModelMetrics"] as $key => $value){
                $obj = new ModelMetrics();
                $obj->deserialize($value);
                array_push($this->ModelMetrics, $obj);
            }
        }
    }
}
