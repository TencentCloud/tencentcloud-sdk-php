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
 * DatasetProgress
 *
 * @method SimpleCFSConfig getDatasetCFSConfig() 获取数据集配置
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasetCFSConfig(SimpleCFSConfig $DatasetCFSConfig) 设置数据集配置
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getScoredCount() 获取已标注数量
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScoredCount(integer $ScoredCount) 设置已标注数量
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTotalCount() 获取总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTotalCount(integer $TotalCount) 设置总数
注意：此字段可能返回 null，表示取不到有效值。
 */
class DatasetProgress extends AbstractModel
{
    /**
     * @var SimpleCFSConfig 数据集配置
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasetCFSConfig;

    /**
     * @var integer 已标注数量
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ScoredCount;

    /**
     * @var integer 总数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TotalCount;

    /**
     * @param SimpleCFSConfig $DatasetCFSConfig 数据集配置
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ScoredCount 已标注数量
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TotalCount 总数
注意：此字段可能返回 null，表示取不到有效值。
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

        if (array_key_exists("ScoredCount",$param) and $param["ScoredCount"] !== null) {
            $this->ScoredCount = $param["ScoredCount"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }
    }
}
