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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 维度类型参数
 *
 * @method integer getWindowUnit() 获取时间单位: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setWindowUnit(integer $WindowUnit) 设置时间单位: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTimeFormat() 获取时间格式
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimeFormat(string $TimeFormat) 设置时间格式
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTimePrecision() 获取时间精度: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimePrecision(integer $TimePrecision) 设置时间精度: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDictCodeId() 获取字典表ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDictCodeId(string $DictCodeId) 设置字典表ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsStart() 获取是否开始时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsStart(boolean $IsStart) 设置是否开始时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsEnd() 获取是否结束时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsEnd(boolean $IsEnd) 设置是否结束时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDictItems() 获取字典项列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDictItems(array $DictItems) 设置字典项列表
注意：此字段可能返回 null，表示取不到有效值。
 */
class DimensionTypeParamVO extends AbstractModel
{
    /**
     * @var integer 时间单位: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $WindowUnit;

    /**
     * @var string 时间格式
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimeFormat;

    /**
     * @var integer 时间精度: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimePrecision;

    /**
     * @var string 字典表ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DictCodeId;

    /**
     * @var boolean 是否开始时间
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsStart;

    /**
     * @var boolean 是否结束时间
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsEnd;

    /**
     * @var array 字典项列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DictItems;

    /**
     * @param integer $WindowUnit 时间单位: 1-NANOSECOND 2-MICROSECOND 3-MILLISECOND 4-SECOND 5-MINUTE 6-HOUR 7-DAY 8-WEEK 9-MONTH 10-QUARTER 11-YEAR -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TimeFormat 时间格式
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TimePrecision 时间精度: 1-YEAR 2-MONTH 3-DAY 4-HOUR 5-MINUTE 6-SECOND 7-MILLISECOND 8-WEEK 9-QUARTER -999-UNKNOW
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DictCodeId 字典表ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsStart 是否开始时间
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsEnd 是否结束时间
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $DictItems 字典项列表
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
        if (array_key_exists("WindowUnit",$param) and $param["WindowUnit"] !== null) {
            $this->WindowUnit = $param["WindowUnit"];
        }

        if (array_key_exists("TimeFormat",$param) and $param["TimeFormat"] !== null) {
            $this->TimeFormat = $param["TimeFormat"];
        }

        if (array_key_exists("TimePrecision",$param) and $param["TimePrecision"] !== null) {
            $this->TimePrecision = $param["TimePrecision"];
        }

        if (array_key_exists("DictCodeId",$param) and $param["DictCodeId"] !== null) {
            $this->DictCodeId = $param["DictCodeId"];
        }

        if (array_key_exists("IsStart",$param) and $param["IsStart"] !== null) {
            $this->IsStart = $param["IsStart"];
        }

        if (array_key_exists("IsEnd",$param) and $param["IsEnd"] !== null) {
            $this->IsEnd = $param["IsEnd"];
        }

        if (array_key_exists("DictItems",$param) and $param["DictItems"] !== null) {
            $this->DictItems = [];
            foreach ($param["DictItems"] as $key => $value){
                $obj = new DictItemVO();
                $obj->deserialize($value);
                array_push($this->DictItems, $obj);
            }
        }
    }
}
