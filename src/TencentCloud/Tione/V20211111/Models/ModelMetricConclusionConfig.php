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
 * 模型名为<ModelName>的模型，指标选哪些并发作为最终结果
 *
 * @method string getModelName() 获取模型名称
 * @method void setModelName(string $ModelName) 设置模型名称
 * @method array getModelPerfConfigList() 获取该模型下的压测配置结论
 * @method void setModelPerfConfigList(array $ModelPerfConfigList) 设置该模型下的压测配置结论
 */
class ModelMetricConclusionConfig extends AbstractModel
{
    /**
     * @var string 模型名称
     */
    public $ModelName;

    /**
     * @var array 该模型下的压测配置结论
     */
    public $ModelPerfConfigList;

    /**
     * @param string $ModelName 模型名称
     * @param array $ModelPerfConfigList 该模型下的压测配置结论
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
        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("ModelPerfConfigList",$param) and $param["ModelPerfConfigList"] !== null) {
            $this->ModelPerfConfigList = [];
            foreach ($param["ModelPerfConfigList"] as $key => $value){
                $obj = new ModelPerfConfig();
                $obj->deserialize($value);
                array_push($this->ModelPerfConfigList, $obj);
            }
        }
    }
}
