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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 自动轮换配置
 *
 * @method boolean getEnabled() 获取<p>是否开启轮转</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否开启轮转</p>
 * @method string getPeriodUnit() 获取<p>轮转间隔单位</p><p>枚举值：</p><ul><li>Week： 周</li><li>Month： 月</li></ul>
 * @method void setPeriodUnit(string $PeriodUnit) 设置<p>轮转间隔单位</p><p>枚举值：</p><ul><li>Week： 周</li><li>Month： 月</li></ul>
 * @method integer getPeriodInterval() 获取<p>轮转间隔，Week：1、2；Month：1、2、3</p><p>取值范围：[1, 3]</p>
 * @method void setPeriodInterval(integer $PeriodInterval) 设置<p>轮转间隔，Week：1、2；Month：1、2、3</p><p>取值范围：[1, 3]</p>
 * @method integer getDayOfWeek() 获取<p>每周几轮转</p><p>取值范围：[1, 7]</p>
 * @method void setDayOfWeek(integer $DayOfWeek) 设置<p>每周几轮转</p><p>取值范围：[1, 7]</p>
 * @method integer getDayOfMonth() 获取<p>每月几号轮转</p><p>取值范围：[1, 31]</p>
 * @method void setDayOfMonth(integer $DayOfMonth) 设置<p>每月几号轮转</p><p>取值范围：[1, 31]</p>
 * @method string getTime() 获取<p>轮转时间，取值：00:00～23:59</p>
 * @method void setTime(string $Time) 设置<p>轮转时间，取值：00:00～23:59</p>
 * @method integer getOldKeyRetentionPeriod() 获取<p>旧凭证过期时间，取值0～720，并且不超过一个周期</p><p>取值范围：[0, 720]</p>
 * @method void setOldKeyRetentionPeriod(integer $OldKeyRetentionPeriod) 设置<p>旧凭证过期时间，取值0～720，并且不超过一个周期</p><p>取值范围：[0, 720]</p>
 * @method string getNextRotationTime() 获取<p>下次轮转时间</p>
 * @method void setNextRotationTime(string $NextRotationTime) 设置<p>下次轮转时间</p>
 */
class RotationConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否开启轮转</p>
     */
    public $Enabled;

    /**
     * @var string <p>轮转间隔单位</p><p>枚举值：</p><ul><li>Week： 周</li><li>Month： 月</li></ul>
     */
    public $PeriodUnit;

    /**
     * @var integer <p>轮转间隔，Week：1、2；Month：1、2、3</p><p>取值范围：[1, 3]</p>
     */
    public $PeriodInterval;

    /**
     * @var integer <p>每周几轮转</p><p>取值范围：[1, 7]</p>
     */
    public $DayOfWeek;

    /**
     * @var integer <p>每月几号轮转</p><p>取值范围：[1, 31]</p>
     */
    public $DayOfMonth;

    /**
     * @var string <p>轮转时间，取值：00:00～23:59</p>
     */
    public $Time;

    /**
     * @var integer <p>旧凭证过期时间，取值0～720，并且不超过一个周期</p><p>取值范围：[0, 720]</p>
     */
    public $OldKeyRetentionPeriod;

    /**
     * @var string <p>下次轮转时间</p>
     */
    public $NextRotationTime;

    /**
     * @param boolean $Enabled <p>是否开启轮转</p>
     * @param string $PeriodUnit <p>轮转间隔单位</p><p>枚举值：</p><ul><li>Week： 周</li><li>Month： 月</li></ul>
     * @param integer $PeriodInterval <p>轮转间隔，Week：1、2；Month：1、2、3</p><p>取值范围：[1, 3]</p>
     * @param integer $DayOfWeek <p>每周几轮转</p><p>取值范围：[1, 7]</p>
     * @param integer $DayOfMonth <p>每月几号轮转</p><p>取值范围：[1, 31]</p>
     * @param string $Time <p>轮转时间，取值：00:00～23:59</p>
     * @param integer $OldKeyRetentionPeriod <p>旧凭证过期时间，取值0～720，并且不超过一个周期</p><p>取值范围：[0, 720]</p>
     * @param string $NextRotationTime <p>下次轮转时间</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("PeriodUnit",$param) and $param["PeriodUnit"] !== null) {
            $this->PeriodUnit = $param["PeriodUnit"];
        }

        if (array_key_exists("PeriodInterval",$param) and $param["PeriodInterval"] !== null) {
            $this->PeriodInterval = $param["PeriodInterval"];
        }

        if (array_key_exists("DayOfWeek",$param) and $param["DayOfWeek"] !== null) {
            $this->DayOfWeek = $param["DayOfWeek"];
        }

        if (array_key_exists("DayOfMonth",$param) and $param["DayOfMonth"] !== null) {
            $this->DayOfMonth = $param["DayOfMonth"];
        }

        if (array_key_exists("Time",$param) and $param["Time"] !== null) {
            $this->Time = $param["Time"];
        }

        if (array_key_exists("OldKeyRetentionPeriod",$param) and $param["OldKeyRetentionPeriod"] !== null) {
            $this->OldKeyRetentionPeriod = $param["OldKeyRetentionPeriod"];
        }

        if (array_key_exists("NextRotationTime",$param) and $param["NextRotationTime"] !== null) {
            $this->NextRotationTime = $param["NextRotationTime"];
        }
    }
}
