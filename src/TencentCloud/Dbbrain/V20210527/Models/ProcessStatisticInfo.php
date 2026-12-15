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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 会话统计信息（按指定维度聚合，维度值由 Dimension 字段标识，如 SqlTag）。
 *
 * @method string getDimension() 获取<p>统计分析的维度，如 SqlTag。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDimension(string $Dimension) 设置<p>统计分析的维度，如 SqlTag。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getData() 获取<p>统计分析的维度下的统计数据详情。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setData(array $Data) 设置<p>统计分析的维度下的统计数据详情。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class ProcessStatisticInfo extends AbstractModel
{
    /**
     * @var string <p>统计分析的维度，如 SqlTag。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Dimension;

    /**
     * @var array <p>统计分析的维度下的统计数据详情。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Data;

    /**
     * @param string $Dimension <p>统计分析的维度，如 SqlTag。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Data <p>统计分析的维度下的统计数据详情。</p>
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
        if (array_key_exists("Dimension",$param) and $param["Dimension"] !== null) {
            $this->Dimension = $param["Dimension"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = [];
            foreach ($param["Data"] as $key => $value){
                $obj = new StatisticDataInfo();
                $obj->deserialize($value);
                array_push($this->Data, $obj);
            }
        }
    }
}
