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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 一致性校验选项
 *
 * @method string getMethod() 获取<p>对比方式：dataCheck(完整数据对比)、sampleDataCheck(抽样数据对比)、rowsCount(行数对比), 默认为dataCheck</p>
 * @method void setMethod(string $Method) 设置<p>对比方式：dataCheck(完整数据对比)、sampleDataCheck(抽样数据对比)、rowsCount(行数对比), 默认为dataCheck</p>
 * @method integer getSampleRate() 获取<p>抽样比例;范围0,100。默认为100</p>
 * @method void setSampleRate(integer $SampleRate) 设置<p>抽样比例;范围0,100。默认为100</p>
 * @method integer getThreadCount() 获取<p>线程数，取值1-8，默认为1</p>
 * @method void setThreadCount(integer $ThreadCount) 设置<p>线程数，取值1-8，默认为1</p>
 * @method string getType() 获取<p>对比类型：builtin（内置校验）、independent（独立校验）。默认为builtin，mongodb及redis链路不支持独立校验。</p>
 * @method void setType(string $Type) 设置<p>对比类型：builtin（内置校验）、independent（独立校验）。默认为builtin，mongodb及redis链路不支持独立校验。</p>
 * @method array getCompareMode() 获取<p>校验类型，枚举值：structureCheck-结构校验(目前仅postgresql支持)、full-全量校验、increment-增量校验(如果勾选了增量校验，Method只能选dataCheck)、advanceObject-数据库信息校验(目前仅mongodb支持)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCompareMode(array $CompareMode) 设置<p>校验类型，枚举值：structureCheck-结构校验(目前仅postgresql支持)、full-全量校验、increment-增量校验(如果勾选了增量校验，Method只能选dataCheck)、advanceObject-数据库信息校验(目前仅mongodb支持)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getReCheckTime() 获取<p>复检次数</p>
 * @method void setReCheckTime(integer $ReCheckTime) 设置<p>复检次数</p>
 * @method integer getReCheckInterval() 获取<p>复检时间间隔，单位为分钟，取值 1-60</p>
 * @method void setReCheckInterval(integer $ReCheckInterval) 设置<p>复检时间间隔，单位为分钟，取值 1-60</p>
 */
class CompareOptions extends AbstractModel
{
    /**
     * @var string <p>对比方式：dataCheck(完整数据对比)、sampleDataCheck(抽样数据对比)、rowsCount(行数对比), 默认为dataCheck</p>
     */
    public $Method;

    /**
     * @var integer <p>抽样比例;范围0,100。默认为100</p>
     */
    public $SampleRate;

    /**
     * @var integer <p>线程数，取值1-8，默认为1</p>
     */
    public $ThreadCount;

    /**
     * @var string <p>对比类型：builtin（内置校验）、independent（独立校验）。默认为builtin，mongodb及redis链路不支持独立校验。</p>
     */
    public $Type;

    /**
     * @var array <p>校验类型，枚举值：structureCheck-结构校验(目前仅postgresql支持)、full-全量校验、increment-增量校验(如果勾选了增量校验，Method只能选dataCheck)、advanceObject-数据库信息校验(目前仅mongodb支持)</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CompareMode;

    /**
     * @var integer <p>复检次数</p>
     */
    public $ReCheckTime;

    /**
     * @var integer <p>复检时间间隔，单位为分钟，取值 1-60</p>
     */
    public $ReCheckInterval;

    /**
     * @param string $Method <p>对比方式：dataCheck(完整数据对比)、sampleDataCheck(抽样数据对比)、rowsCount(行数对比), 默认为dataCheck</p>
     * @param integer $SampleRate <p>抽样比例;范围0,100。默认为100</p>
     * @param integer $ThreadCount <p>线程数，取值1-8，默认为1</p>
     * @param string $Type <p>对比类型：builtin（内置校验）、independent（独立校验）。默认为builtin，mongodb及redis链路不支持独立校验。</p>
     * @param array $CompareMode <p>校验类型，枚举值：structureCheck-结构校验(目前仅postgresql支持)、full-全量校验、increment-增量校验(如果勾选了增量校验，Method只能选dataCheck)、advanceObject-数据库信息校验(目前仅mongodb支持)</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ReCheckTime <p>复检次数</p>
     * @param integer $ReCheckInterval <p>复检时间间隔，单位为分钟，取值 1-60</p>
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
        if (array_key_exists("Method",$param) and $param["Method"] !== null) {
            $this->Method = $param["Method"];
        }

        if (array_key_exists("SampleRate",$param) and $param["SampleRate"] !== null) {
            $this->SampleRate = $param["SampleRate"];
        }

        if (array_key_exists("ThreadCount",$param) and $param["ThreadCount"] !== null) {
            $this->ThreadCount = $param["ThreadCount"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("CompareMode",$param) and $param["CompareMode"] !== null) {
            $this->CompareMode = $param["CompareMode"];
        }

        if (array_key_exists("ReCheckTime",$param) and $param["ReCheckTime"] !== null) {
            $this->ReCheckTime = $param["ReCheckTime"];
        }

        if (array_key_exists("ReCheckInterval",$param) and $param["ReCheckInterval"] !== null) {
            $this->ReCheckInterval = $param["ReCheckInterval"];
        }
    }
}
