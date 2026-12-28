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
namespace TencentCloud\Sqlserver\V20180328\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 账号登录事件单条明细
 *
 * @method string getLoginName() 获取<p>账号名</p>
 * @method void setLoginName(string $LoginName) 设置<p>账号名</p>
 * @method string getActionId() 获取<p>事件代码：LGIS-登录成功 / LGIF-登录失败 / LGO-登出</p>
 * @method void setActionId(string $ActionId) 设置<p>事件代码：LGIS-登录成功 / LGIF-登录失败 / LGO-登出</p>
 * @method string getActionIdDesc() 获取<p>事件代码的可读描述，如 LOGIN SUCCEEDED / LOGIN FAILED / LOGOUT</p>
 * @method void setActionIdDesc(string $ActionIdDesc) 设置<p>事件代码的可读描述，如 LOGIN SUCCEEDED / LOGIN FAILED / LOGOUT</p>
 * @method string getEventTimeUtc() 获取<p>事件发生时间（UTC，格式 YYYY-MM-DD HH:mm:ss.fff）</p>
 * @method void setEventTimeUtc(string $EventTimeUtc) 设置<p>事件发生时间（UTC，格式 YYYY-MM-DD HH:mm:ss.fff）</p>
 * @method string getEventTimeLocal() 获取<p>事件发生时间（北京时间，格式 YYYY-MM-DD HH:mm:ss.fff）</p>
 * @method void setEventTimeLocal(string $EventTimeLocal) 设置<p>事件发生时间（北京时间，格式 YYYY-MM-DD HH:mm:ss.fff）</p>
 * @method integer getSessionId() 获取<p>SQL Server 会话 ID</p>
 * @method void setSessionId(integer $SessionId) 设置<p>SQL Server 会话 ID</p>
 * @method string getHostName() 获取<p>客户端主机名（SQL Server 2014 版本可能为空）</p>
 * @method void setHostName(string $HostName) 设置<p>客户端主机名（SQL Server 2014 版本可能为空）</p>
 * @method string getClientIp() 获取<p>客户端来源 IP</p>
 * @method void setClientIp(string $ClientIp) 设置<p>客户端来源 IP</p>
 * @method string getApplicationName() 获取<p>客户端应用名（SQL Server 2014 版本可能为空）</p>
 * @method void setApplicationName(string $ApplicationName) 设置<p>客户端应用名（SQL Server 2014 版本可能为空）</p>
 * @method integer getSucceeded() 获取<p>是否成功：1-成功，0-失败</p>
 * @method void setSucceeded(integer $Succeeded) 设置<p>是否成功：1-成功，0-失败</p>
 */
class LoginEventRecord extends AbstractModel
{
    /**
     * @var string <p>账号名</p>
     */
    public $LoginName;

    /**
     * @var string <p>事件代码：LGIS-登录成功 / LGIF-登录失败 / LGO-登出</p>
     */
    public $ActionId;

    /**
     * @var string <p>事件代码的可读描述，如 LOGIN SUCCEEDED / LOGIN FAILED / LOGOUT</p>
     */
    public $ActionIdDesc;

    /**
     * @var string <p>事件发生时间（UTC，格式 YYYY-MM-DD HH:mm:ss.fff）</p>
     */
    public $EventTimeUtc;

    /**
     * @var string <p>事件发生时间（北京时间，格式 YYYY-MM-DD HH:mm:ss.fff）</p>
     */
    public $EventTimeLocal;

    /**
     * @var integer <p>SQL Server 会话 ID</p>
     */
    public $SessionId;

    /**
     * @var string <p>客户端主机名（SQL Server 2014 版本可能为空）</p>
     */
    public $HostName;

    /**
     * @var string <p>客户端来源 IP</p>
     */
    public $ClientIp;

    /**
     * @var string <p>客户端应用名（SQL Server 2014 版本可能为空）</p>
     */
    public $ApplicationName;

    /**
     * @var integer <p>是否成功：1-成功，0-失败</p>
     */
    public $Succeeded;

    /**
     * @param string $LoginName <p>账号名</p>
     * @param string $ActionId <p>事件代码：LGIS-登录成功 / LGIF-登录失败 / LGO-登出</p>
     * @param string $ActionIdDesc <p>事件代码的可读描述，如 LOGIN SUCCEEDED / LOGIN FAILED / LOGOUT</p>
     * @param string $EventTimeUtc <p>事件发生时间（UTC，格式 YYYY-MM-DD HH:mm:ss.fff）</p>
     * @param string $EventTimeLocal <p>事件发生时间（北京时间，格式 YYYY-MM-DD HH:mm:ss.fff）</p>
     * @param integer $SessionId <p>SQL Server 会话 ID</p>
     * @param string $HostName <p>客户端主机名（SQL Server 2014 版本可能为空）</p>
     * @param string $ClientIp <p>客户端来源 IP</p>
     * @param string $ApplicationName <p>客户端应用名（SQL Server 2014 版本可能为空）</p>
     * @param integer $Succeeded <p>是否成功：1-成功，0-失败</p>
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
        if (array_key_exists("LoginName",$param) and $param["LoginName"] !== null) {
            $this->LoginName = $param["LoginName"];
        }

        if (array_key_exists("ActionId",$param) and $param["ActionId"] !== null) {
            $this->ActionId = $param["ActionId"];
        }

        if (array_key_exists("ActionIdDesc",$param) and $param["ActionIdDesc"] !== null) {
            $this->ActionIdDesc = $param["ActionIdDesc"];
        }

        if (array_key_exists("EventTimeUtc",$param) and $param["EventTimeUtc"] !== null) {
            $this->EventTimeUtc = $param["EventTimeUtc"];
        }

        if (array_key_exists("EventTimeLocal",$param) and $param["EventTimeLocal"] !== null) {
            $this->EventTimeLocal = $param["EventTimeLocal"];
        }

        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("HostName",$param) and $param["HostName"] !== null) {
            $this->HostName = $param["HostName"];
        }

        if (array_key_exists("ClientIp",$param) and $param["ClientIp"] !== null) {
            $this->ClientIp = $param["ClientIp"];
        }

        if (array_key_exists("ApplicationName",$param) and $param["ApplicationName"] !== null) {
            $this->ApplicationName = $param["ApplicationName"];
        }

        if (array_key_exists("Succeeded",$param) and $param["Succeeded"] !== null) {
            $this->Succeeded = $param["Succeeded"];
        }
    }
}
