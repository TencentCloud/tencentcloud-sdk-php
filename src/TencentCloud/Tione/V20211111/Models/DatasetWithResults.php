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
 * DatasetWithResults
 *
 * @method SimpleCFSConfig getDatasetCFSConfig() 获取评测集路径信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasetCFSConfig(SimpleCFSConfig $DatasetCFSConfig) 设置评测集路径信息
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getOutputs() 获取评测输出配置
 * @method void setOutputs(array $Outputs) 设置评测输出配置
 */
class DatasetWithResults extends AbstractModel
{
    /**
     * @var SimpleCFSConfig 评测集路径信息
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasetCFSConfig;

    /**
     * @var array 评测输出配置
     */
    public $Outputs;

    /**
     * @param SimpleCFSConfig $DatasetCFSConfig 评测集路径信息
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Outputs 评测输出配置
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
        if (array_key_exists("DatasetCFSConfig",$param) and $param["DatasetCFSConfig"] !== null) {
            $this->DatasetCFSConfig = new SimpleCFSConfig();
            $this->DatasetCFSConfig->deserialize($param["DatasetCFSConfig"]);
        }

        if (array_key_exists("Outputs",$param) and $param["Outputs"] !== null) {
            $this->Outputs = [];
            foreach ($param["Outputs"] as $key => $value){
                $obj = new EvaluationOutput();
                $obj->deserialize($value);
                array_push($this->Outputs, $obj);
            }
        }
    }
}
