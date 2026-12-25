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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Token 限额信息
 *
 * @method string getPkgId() 获取<p>限额包 ID。</p>
 * @method void setPkgId(string $PkgId) 设置<p>限额包 ID。</p>
 * @method integer getStatus() 获取<p>限额包状态。取值：1（正常）、3（已耗尽）、4（已销毁）。</p>
 * @method void setStatus(integer $Status) 设置<p>限额包状态。取值：1（正常）、3（已耗尽）、4（已销毁）。</p>
 * @method string getCycleUnit() 获取<p>限额周期。取值：d（按日）、m（按月）、lifetime（总额度，不重置）。</p>
 * @method void setCycleUnit(string $CycleUnit) 设置<p>限额周期。取值：d（按日）、m（按月）、lifetime（总额度，不重置）。</p>
 * @method string getCycleCredits() 获取<p>维度当期限额总量（Token 数）。使用字符串避免大数精度丢失。</p>
 * @method void setCycleCredits(string $CycleCredits) 设置<p>维度当期限额总量（Token 数）。使用字符串避免大数精度丢失。</p>
 * @method string getCycleUsed() 获取<p>维度当期已使用量（Token 数）。使用字符串避免大数精度丢失。</p>
 * @method void setCycleUsed(string $CycleUsed) 设置<p>维度当期已使用量（Token 数）。使用字符串避免大数精度丢失。</p>
 * @method string getStartTime() 获取<p>限额生效起始时间。</p>
 * @method void setStartTime(string $StartTime) 设置<p>限额生效起始时间。</p>
 * @method string getExpireTime() 获取<p>限额过期时间。</p>
 * @method void setExpireTime(string $ExpireTime) 设置<p>限额过期时间。</p>
 * @method integer getMonthStartDay() 获取<p>月度重置日，1–31；仅月度周期返回。</p>
 * @method void setMonthStartDay(integer $MonthStartDay) 设置<p>月度重置日，1–31；仅月度周期返回。</p>
 */
class QuotaInfo extends AbstractModel
{
    /**
     * @var string <p>限额包 ID。</p>
     */
    public $PkgId;

    /**
     * @var integer <p>限额包状态。取值：1（正常）、3（已耗尽）、4（已销毁）。</p>
     */
    public $Status;

    /**
     * @var string <p>限额周期。取值：d（按日）、m（按月）、lifetime（总额度，不重置）。</p>
     */
    public $CycleUnit;

    /**
     * @var string <p>维度当期限额总量（Token 数）。使用字符串避免大数精度丢失。</p>
     */
    public $CycleCredits;

    /**
     * @var string <p>维度当期已使用量（Token 数）。使用字符串避免大数精度丢失。</p>
     */
    public $CycleUsed;

    /**
     * @var string <p>限额生效起始时间。</p>
     */
    public $StartTime;

    /**
     * @var string <p>限额过期时间。</p>
     */
    public $ExpireTime;

    /**
     * @var integer <p>月度重置日，1–31；仅月度周期返回。</p>
     */
    public $MonthStartDay;

    /**
     * @param string $PkgId <p>限额包 ID。</p>
     * @param integer $Status <p>限额包状态。取值：1（正常）、3（已耗尽）、4（已销毁）。</p>
     * @param string $CycleUnit <p>限额周期。取值：d（按日）、m（按月）、lifetime（总额度，不重置）。</p>
     * @param string $CycleCredits <p>维度当期限额总量（Token 数）。使用字符串避免大数精度丢失。</p>
     * @param string $CycleUsed <p>维度当期已使用量（Token 数）。使用字符串避免大数精度丢失。</p>
     * @param string $StartTime <p>限额生效起始时间。</p>
     * @param string $ExpireTime <p>限额过期时间。</p>
     * @param integer $MonthStartDay <p>月度重置日，1–31；仅月度周期返回。</p>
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
        if (array_key_exists("PkgId",$param) and $param["PkgId"] !== null) {
            $this->PkgId = $param["PkgId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CycleUnit",$param) and $param["CycleUnit"] !== null) {
            $this->CycleUnit = $param["CycleUnit"];
        }

        if (array_key_exists("CycleCredits",$param) and $param["CycleCredits"] !== null) {
            $this->CycleCredits = $param["CycleCredits"];
        }

        if (array_key_exists("CycleUsed",$param) and $param["CycleUsed"] !== null) {
            $this->CycleUsed = $param["CycleUsed"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("MonthStartDay",$param) and $param["MonthStartDay"] !== null) {
            $this->MonthStartDay = $param["MonthStartDay"];
        }
    }
}
