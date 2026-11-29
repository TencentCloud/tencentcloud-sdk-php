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
 * 元数据采集调度配置
 *
 * @method string getCycleType() 获取<p>周期类型，必填。取值：</p><ul><li>ONE_TIME_CYCLE：一次性（不周期触发，创建时立即运行一次，CrontabExpression 不填）</li><li>HOUR_CYCLE：每小时，CrontabExpression 形如 0 30 * * * ?</li><li>DAY_CYCLE：每天，CrontabExpression 形如 0 0 2 * * ?</li><li>WEEK_CYCLE：每周，CrontabExpression 形如 0 0 2 ? * MON,THU</li><li>MONTH_CYCLE：每月，CrontabExpression 形如 0 0 2 1,15,L * ?</li></ul><p>不支持分钟级、年级周期；最小触发间隔 1 小时</p>
 * @method void setCycleType(string $CycleType) 设置<p>周期类型，必填。取值：</p><ul><li>ONE_TIME_CYCLE：一次性（不周期触发，创建时立即运行一次，CrontabExpression 不填）</li><li>HOUR_CYCLE：每小时，CrontabExpression 形如 0 30 * * * ?</li><li>DAY_CYCLE：每天，CrontabExpression 形如 0 0 2 * * ?</li><li>WEEK_CYCLE：每周，CrontabExpression 形如 0 0 2 ? * MON,THU</li><li>MONTH_CYCLE：每月，CrontabExpression 形如 0 0 2 1,15,L * ?</li></ul><p>不支持分钟级、年级周期；最小触发间隔 1 小时</p>
 * @method string getConfigMode() 获取<p>配置方式，选填。仅支持 COMMON（常规，按 CycleType 配置周期），不填默认 COMMON</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConfigMode(string $ConfigMode) 设置<p>配置方式，选填。仅支持 COMMON（常规，按 CycleType 配置周期），不填默认 COMMON</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCrontabExpression() 获取<p>Cron 表达式（Quartz 6 段：秒 分 时 日 月 周），CycleType 非 ONE_TIME_CYCLE 时必填；须与 CycleType 及 Minute / Hour / WeekDays / MonthDays 明细一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCrontabExpression(string $CrontabExpression) 设置<p>Cron 表达式（Quartz 6 段：秒 分 时 日 月 周），CycleType 非 ONE_TIME_CYCLE 时必填；须与 CycleType 及 Minute / Hour / WeekDays / MonthDays 明细一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSchedulerTimeZone() 获取<p>调度时区（IANA 时区名），选填，如 Asia/Shanghai、UTC；不填默认 Asia/Shanghai</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSchedulerTimeZone(string $SchedulerTimeZone) 设置<p>调度时区（IANA 时区名），选填，如 Asia/Shanghai、UTC；不填默认 Asia/Shanghai</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStartTime() 获取<p>调度生效起始时间（毫秒时间戳），选填，0 表示不限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStartTime(string $StartTime) 设置<p>调度生效起始时间（毫秒时间戳），选填，0 表示不限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEndTime() 获取<p>调度生效截止时间（毫秒时间戳），选填，0 表示不限；非 0 时必须大于 StartTime</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEndTime(string $EndTime) 设置<p>调度生效截止时间（毫秒时间戳），选填，0 表示不限；非 0 时必须大于 StartTime</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMinute() 获取<p>周期明细-分钟（0~59），选填；HOUR_CYCLE 时用于前端回显，须与 CrontabExpression 分钟位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMinute(integer $Minute) 设置<p>周期明细-分钟（0~59），选填；HOUR_CYCLE 时用于前端回显，须与 CrontabExpression 分钟位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getHour() 获取<p>周期明细-小时（0~23），选填；DAY_CYCLE / WEEK_CYCLE / MONTH_CYCLE 时用于前端回显，须与 CrontabExpression 小时位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHour(integer $Hour) 设置<p>周期明细-小时（0~23），选填；DAY_CYCLE / WEEK_CYCLE / MONTH_CYCLE 时用于前端回显，须与 CrontabExpression 小时位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getWeekDays() 获取<p>周期明细-星期，选填；WEEK_CYCLE 时用于前端回显。取值 1~7（1=周一 … 7=周日），须与 CrontabExpression 星期位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setWeekDays(array $WeekDays) 设置<p>周期明细-星期，选填；WEEK_CYCLE 时用于前端回显。取值 1~7（1=周一 … 7=周日），须与 CrontabExpression 星期位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getMonthDays() 获取<p>周期明细-日期，选填；MONTH_CYCLE 时用于前端回显。取值 1~31，-1 表示月末（Cron 中的 L），须与 CrontabExpression 日期位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMonthDays(array $MonthDays) 设置<p>周期明细-日期，选填；MONTH_CYCLE 时用于前端回显。取值 1~31，-1 表示月末（Cron 中的 L），须与 CrontabExpression 日期位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MetaCollectTriggerConfig extends AbstractModel
{
    /**
     * @var string <p>周期类型，必填。取值：</p><ul><li>ONE_TIME_CYCLE：一次性（不周期触发，创建时立即运行一次，CrontabExpression 不填）</li><li>HOUR_CYCLE：每小时，CrontabExpression 形如 0 30 * * * ?</li><li>DAY_CYCLE：每天，CrontabExpression 形如 0 0 2 * * ?</li><li>WEEK_CYCLE：每周，CrontabExpression 形如 0 0 2 ? * MON,THU</li><li>MONTH_CYCLE：每月，CrontabExpression 形如 0 0 2 1,15,L * ?</li></ul><p>不支持分钟级、年级周期；最小触发间隔 1 小时</p>
     */
    public $CycleType;

    /**
     * @var string <p>配置方式，选填。仅支持 COMMON（常规，按 CycleType 配置周期），不填默认 COMMON</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConfigMode;

    /**
     * @var string <p>Cron 表达式（Quartz 6 段：秒 分 时 日 月 周），CycleType 非 ONE_TIME_CYCLE 时必填；须与 CycleType 及 Minute / Hour / WeekDays / MonthDays 明细一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CrontabExpression;

    /**
     * @var string <p>调度时区（IANA 时区名），选填，如 Asia/Shanghai、UTC；不填默认 Asia/Shanghai</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SchedulerTimeZone;

    /**
     * @var string <p>调度生效起始时间（毫秒时间戳），选填，0 表示不限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StartTime;

    /**
     * @var string <p>调度生效截止时间（毫秒时间戳），选填，0 表示不限；非 0 时必须大于 StartTime</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EndTime;

    /**
     * @var integer <p>周期明细-分钟（0~59），选填；HOUR_CYCLE 时用于前端回显，须与 CrontabExpression 分钟位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Minute;

    /**
     * @var integer <p>周期明细-小时（0~23），选填；DAY_CYCLE / WEEK_CYCLE / MONTH_CYCLE 时用于前端回显，须与 CrontabExpression 小时位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Hour;

    /**
     * @var array <p>周期明细-星期，选填；WEEK_CYCLE 时用于前端回显。取值 1~7（1=周一 … 7=周日），须与 CrontabExpression 星期位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $WeekDays;

    /**
     * @var array <p>周期明细-日期，选填；MONTH_CYCLE 时用于前端回显。取值 1~31，-1 表示月末（Cron 中的 L），须与 CrontabExpression 日期位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MonthDays;

    /**
     * @param string $CycleType <p>周期类型，必填。取值：</p><ul><li>ONE_TIME_CYCLE：一次性（不周期触发，创建时立即运行一次，CrontabExpression 不填）</li><li>HOUR_CYCLE：每小时，CrontabExpression 形如 0 30 * * * ?</li><li>DAY_CYCLE：每天，CrontabExpression 形如 0 0 2 * * ?</li><li>WEEK_CYCLE：每周，CrontabExpression 形如 0 0 2 ? * MON,THU</li><li>MONTH_CYCLE：每月，CrontabExpression 形如 0 0 2 1,15,L * ?</li></ul><p>不支持分钟级、年级周期；最小触发间隔 1 小时</p>
     * @param string $ConfigMode <p>配置方式，选填。仅支持 COMMON（常规，按 CycleType 配置周期），不填默认 COMMON</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CrontabExpression <p>Cron 表达式（Quartz 6 段：秒 分 时 日 月 周），CycleType 非 ONE_TIME_CYCLE 时必填；须与 CycleType 及 Minute / Hour / WeekDays / MonthDays 明细一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SchedulerTimeZone <p>调度时区（IANA 时区名），选填，如 Asia/Shanghai、UTC；不填默认 Asia/Shanghai</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StartTime <p>调度生效起始时间（毫秒时间戳），选填，0 表示不限</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EndTime <p>调度生效截止时间（毫秒时间戳），选填，0 表示不限；非 0 时必须大于 StartTime</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Minute <p>周期明细-分钟（0~59），选填；HOUR_CYCLE 时用于前端回显，须与 CrontabExpression 分钟位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Hour <p>周期明细-小时（0~23），选填；DAY_CYCLE / WEEK_CYCLE / MONTH_CYCLE 时用于前端回显，须与 CrontabExpression 小时位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $WeekDays <p>周期明细-星期，选填；WEEK_CYCLE 时用于前端回显。取值 1~7（1=周一 … 7=周日），须与 CrontabExpression 星期位一致</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $MonthDays <p>周期明细-日期，选填；MONTH_CYCLE 时用于前端回显。取值 1~31，-1 表示月末（Cron 中的 L），须与 CrontabExpression 日期位一致</p>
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
        if (array_key_exists("CycleType",$param) and $param["CycleType"] !== null) {
            $this->CycleType = $param["CycleType"];
        }

        if (array_key_exists("ConfigMode",$param) and $param["ConfigMode"] !== null) {
            $this->ConfigMode = $param["ConfigMode"];
        }

        if (array_key_exists("CrontabExpression",$param) and $param["CrontabExpression"] !== null) {
            $this->CrontabExpression = $param["CrontabExpression"];
        }

        if (array_key_exists("SchedulerTimeZone",$param) and $param["SchedulerTimeZone"] !== null) {
            $this->SchedulerTimeZone = $param["SchedulerTimeZone"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("Minute",$param) and $param["Minute"] !== null) {
            $this->Minute = $param["Minute"];
        }

        if (array_key_exists("Hour",$param) and $param["Hour"] !== null) {
            $this->Hour = $param["Hour"];
        }

        if (array_key_exists("WeekDays",$param) and $param["WeekDays"] !== null) {
            $this->WeekDays = $param["WeekDays"];
        }

        if (array_key_exists("MonthDays",$param) and $param["MonthDays"] !== null) {
            $this->MonthDays = $param["MonthDays"];
        }
    }
}
