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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 按天更新的表的资产评分
 *
 * @method string getTableId() 获取<p>表ID</p>
 * @method void setTableId(string $TableId) 设置<p>表ID</p>
 * @method string getDayTime() 获取<p>统计日期</p>
 * @method void setDayTime(string $DayTime) 设置<p>统计日期</p>
 * @method float getIntegrity() 获取<p>表完整性评分</p>
 * @method void setIntegrity(float $Integrity) 设置<p>表完整性评分</p>
 * @method float getSafety() 获取<p>表保障性评分</p>
 * @method void setSafety(float $Safety) 设置<p>表保障性评分</p>
 * @method float getTimeliness() 获取<p>表及时性评分</p>
 * @method void setTimeliness(float $Timeliness) 设置<p>表及时性评分</p>
 * @method float getStability() 获取<p>表稳定性评分</p>
 * @method void setStability(float $Stability) 设置<p>表稳定性评分</p>
 * @method float getNormative() 获取<p>表规范性评分</p>
 * @method void setNormative(float $Normative) 设置<p>表规范性评分</p>
 * @method float getAverage() 获取<p>资产评分平均分</p>
 * @method void setAverage(float $Average) 设置<p>资产评分平均分</p>
 */
class TablePropertyScore extends AbstractModel
{
    /**
     * @var string <p>表ID</p>
     */
    public $TableId;

    /**
     * @var string <p>统计日期</p>
     */
    public $DayTime;

    /**
     * @var float <p>表完整性评分</p>
     */
    public $Integrity;

    /**
     * @var float <p>表保障性评分</p>
     */
    public $Safety;

    /**
     * @var float <p>表及时性评分</p>
     */
    public $Timeliness;

    /**
     * @var float <p>表稳定性评分</p>
     */
    public $Stability;

    /**
     * @var float <p>表规范性评分</p>
     */
    public $Normative;

    /**
     * @var float <p>资产评分平均分</p>
     */
    public $Average;

    /**
     * @param string $TableId <p>表ID</p>
     * @param string $DayTime <p>统计日期</p>
     * @param float $Integrity <p>表完整性评分</p>
     * @param float $Safety <p>表保障性评分</p>
     * @param float $Timeliness <p>表及时性评分</p>
     * @param float $Stability <p>表稳定性评分</p>
     * @param float $Normative <p>表规范性评分</p>
     * @param float $Average <p>资产评分平均分</p>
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
        if (array_key_exists("TableId",$param) and $param["TableId"] !== null) {
            $this->TableId = $param["TableId"];
        }

        if (array_key_exists("DayTime",$param) and $param["DayTime"] !== null) {
            $this->DayTime = $param["DayTime"];
        }

        if (array_key_exists("Integrity",$param) and $param["Integrity"] !== null) {
            $this->Integrity = $param["Integrity"];
        }

        if (array_key_exists("Safety",$param) and $param["Safety"] !== null) {
            $this->Safety = $param["Safety"];
        }

        if (array_key_exists("Timeliness",$param) and $param["Timeliness"] !== null) {
            $this->Timeliness = $param["Timeliness"];
        }

        if (array_key_exists("Stability",$param) and $param["Stability"] !== null) {
            $this->Stability = $param["Stability"];
        }

        if (array_key_exists("Normative",$param) and $param["Normative"] !== null) {
            $this->Normative = $param["Normative"];
        }

        if (array_key_exists("Average",$param) and $param["Average"] !== null) {
            $this->Average = $param["Average"];
        }
    }
}
