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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Agent 时序图表
 *
 * @method string getKey() 获取<p>图表标识</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setKey(string $Key) 设置<p>图表标识</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTitle() 获取<p>图表标题</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTitle(string $Title) 设置<p>图表标题</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUnit() 获取<p>单位</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUnit(string $Unit) 设置<p>单位</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsMultiLine() 获取<p>是否多条曲线</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsMultiLine(boolean $IsMultiLine) 设置<p>是否多条曲线</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSeries() 获取<p>时序数据点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSeries(array $Series) 设置<p>时序数据点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class AgentMetricChart extends AbstractModel
{
    /**
     * @var string <p>图表标识</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Key;

    /**
     * @var string <p>图表标题</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Title;

    /**
     * @var string <p>单位</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Unit;

    /**
     * @var boolean <p>是否多条曲线</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsMultiLine;

    /**
     * @var array <p>时序数据点列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Series;

    /**
     * @param string $Key <p>图表标识</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Title <p>图表标题</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Unit <p>单位</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsMultiLine <p>是否多条曲线</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Series <p>时序数据点列表</p>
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Title",$param) and $param["Title"] !== null) {
            $this->Title = $param["Title"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }

        if (array_key_exists("IsMultiLine",$param) and $param["IsMultiLine"] !== null) {
            $this->IsMultiLine = $param["IsMultiLine"];
        }

        if (array_key_exists("Series",$param) and $param["Series"] !== null) {
            $this->Series = [];
            foreach ($param["Series"] as $key => $value){
                $obj = new AgentMetricPoint();
                $obj->deserialize($value);
                array_push($this->Series, $obj);
            }
        }
    }
}
