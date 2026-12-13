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
namespace TencentCloud\Sms\V20190711\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 短信的下发状态详细信息
 *
 * @method string getUserReceiveTime() 获取<p>用户实际接收到短信的时间。</p>
 * @method void setUserReceiveTime(string $UserReceiveTime) 设置<p>用户实际接收到短信的时间。</p>
 * @method integer getUserReceiveUnixTime() 获取<p>用户实际接收到短信的时间，UNIX 时间戳（单位：秒）。</p>
 * @method void setUserReceiveUnixTime(integer $UserReceiveUnixTime) 设置<p>用户实际接收到短信的时间，UNIX 时间戳（单位：秒）。</p>
 * @method string getNationCode() 获取<p>国家（或地区）码。</p>
 * @method void setNationCode(string $NationCode) 设置<p>国家（或地区）码。</p>
 * @method string getPurePhoneNumber() 获取<p>手机号码,e.164标准，+[国家或地区码][手机号] ，示例如：+8618501234444， 其中前面有一个+号 ，86为国家码，18501234444为手机号。</p>
 * @method void setPurePhoneNumber(string $PurePhoneNumber) 设置<p>手机号码,e.164标准，+[国家或地区码][手机号] ，示例如：+8618501234444， 其中前面有一个+号 ，86为国家码，18501234444为手机号。</p>
 * @method string getPhoneNumber() 获取<p>手机号码，普通格式，示例如：18501234444。</p>
 * @method void setPhoneNumber(string $PhoneNumber) 设置<p>手机号码，普通格式，示例如：18501234444。</p>
 * @method string getSerialNo() 获取<p>本次发送标识 ID。</p>
 * @method void setSerialNo(string $SerialNo) 设置<p>本次发送标识 ID。</p>
 * @method string getReportStatus() 获取<p>实际是否收到的短信接收状态，SUCCESS（下发成功）、FAIL（下发失败）。<br>注：仅当运营商有返回短信接收状态时回包中才会有状态数据。</p>
 * @method void setReportStatus(string $ReportStatus) 设置<p>实际是否收到的短信接收状态，SUCCESS（下发成功）、FAIL（下发失败）。<br>注：仅当运营商有返回短信接收状态时回包中才会有状态数据。</p>
 * @method string getDescription() 获取<p>用户接收短信状态描述。</p>
 * @method void setDescription(string $Description) 设置<p>用户接收短信状态描述。</p>
 * @method string getSubError() 获取<p>子错误码，描述失败具体原因</p><p>参数格式：515</p>
 * @method void setSubError(string $SubError) 设置<p>子错误码，描述失败具体原因</p><p>参数格式：515</p>
 * @method string getSubErrorDesc() 获取<p>子错误码对应的失败原因描述</p>
 * @method void setSubErrorDesc(string $SubErrorDesc) 设置<p>子错误码对应的失败原因描述</p>
 */
class PullSmsSendStatus extends AbstractModel
{
    /**
     * @var string <p>用户实际接收到短信的时间。</p>
     */
    public $UserReceiveTime;

    /**
     * @var integer <p>用户实际接收到短信的时间，UNIX 时间戳（单位：秒）。</p>
     */
    public $UserReceiveUnixTime;

    /**
     * @var string <p>国家（或地区）码。</p>
     */
    public $NationCode;

    /**
     * @var string <p>手机号码,e.164标准，+[国家或地区码][手机号] ，示例如：+8618501234444， 其中前面有一个+号 ，86为国家码，18501234444为手机号。</p>
     */
    public $PurePhoneNumber;

    /**
     * @var string <p>手机号码，普通格式，示例如：18501234444。</p>
     */
    public $PhoneNumber;

    /**
     * @var string <p>本次发送标识 ID。</p>
     */
    public $SerialNo;

    /**
     * @var string <p>实际是否收到的短信接收状态，SUCCESS（下发成功）、FAIL（下发失败）。<br>注：仅当运营商有返回短信接收状态时回包中才会有状态数据。</p>
     */
    public $ReportStatus;

    /**
     * @var string <p>用户接收短信状态描述。</p>
     */
    public $Description;

    /**
     * @var string <p>子错误码，描述失败具体原因</p><p>参数格式：515</p>
     */
    public $SubError;

    /**
     * @var string <p>子错误码对应的失败原因描述</p>
     */
    public $SubErrorDesc;

    /**
     * @param string $UserReceiveTime <p>用户实际接收到短信的时间。</p>
     * @param integer $UserReceiveUnixTime <p>用户实际接收到短信的时间，UNIX 时间戳（单位：秒）。</p>
     * @param string $NationCode <p>国家（或地区）码。</p>
     * @param string $PurePhoneNumber <p>手机号码,e.164标准，+[国家或地区码][手机号] ，示例如：+8618501234444， 其中前面有一个+号 ，86为国家码，18501234444为手机号。</p>
     * @param string $PhoneNumber <p>手机号码，普通格式，示例如：18501234444。</p>
     * @param string $SerialNo <p>本次发送标识 ID。</p>
     * @param string $ReportStatus <p>实际是否收到的短信接收状态，SUCCESS（下发成功）、FAIL（下发失败）。<br>注：仅当运营商有返回短信接收状态时回包中才会有状态数据。</p>
     * @param string $Description <p>用户接收短信状态描述。</p>
     * @param string $SubError <p>子错误码，描述失败具体原因</p><p>参数格式：515</p>
     * @param string $SubErrorDesc <p>子错误码对应的失败原因描述</p>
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
        if (array_key_exists("UserReceiveTime",$param) and $param["UserReceiveTime"] !== null) {
            $this->UserReceiveTime = $param["UserReceiveTime"];
        }

        if (array_key_exists("UserReceiveUnixTime",$param) and $param["UserReceiveUnixTime"] !== null) {
            $this->UserReceiveUnixTime = $param["UserReceiveUnixTime"];
        }

        if (array_key_exists("NationCode",$param) and $param["NationCode"] !== null) {
            $this->NationCode = $param["NationCode"];
        }

        if (array_key_exists("PurePhoneNumber",$param) and $param["PurePhoneNumber"] !== null) {
            $this->PurePhoneNumber = $param["PurePhoneNumber"];
        }

        if (array_key_exists("PhoneNumber",$param) and $param["PhoneNumber"] !== null) {
            $this->PhoneNumber = $param["PhoneNumber"];
        }

        if (array_key_exists("SerialNo",$param) and $param["SerialNo"] !== null) {
            $this->SerialNo = $param["SerialNo"];
        }

        if (array_key_exists("ReportStatus",$param) and $param["ReportStatus"] !== null) {
            $this->ReportStatus = $param["ReportStatus"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("SubError",$param) and $param["SubError"] !== null) {
            $this->SubError = $param["SubError"];
        }

        if (array_key_exists("SubErrorDesc",$param) and $param["SubErrorDesc"] !== null) {
            $this->SubErrorDesc = $param["SubErrorDesc"];
        }
    }
}
