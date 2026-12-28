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
 * 账号登录事件按账号聚合（分页后 ≤ PageSize 行）
 *
 * @method string getLoginName() 获取<p>账号名</p>
 * @method void setLoginName(string $LoginName) 设置<p>账号名</p>
 * @method integer getLoginFailedCount() 获取<p>登录失败次数</p>
 * @method void setLoginFailedCount(integer $LoginFailedCount) 设置<p>登录失败次数</p>
 * @method integer getLoginSuccessCount() 获取<p>登录成功次数</p>
 * @method void setLoginSuccessCount(integer $LoginSuccessCount) 设置<p>登录成功次数</p>
 * @method integer getLoginCount() 获取<p>登录总次数</p>
 * @method void setLoginCount(integer $LoginCount) 设置<p>登录总次数</p>
 * @method integer getLogoutCount() 获取<p>登出次数</p>
 * @method void setLogoutCount(integer $LogoutCount) 设置<p>登出次数</p>
 * @method integer getDistinctIpCount() 获取<p>独立来源 IP 数</p>
 * @method void setDistinctIpCount(integer $DistinctIpCount) 设置<p>独立来源 IP 数</p>
 * @method integer getDistinctHostCount() 获取<p>独立主机名数</p>
 * @method void setDistinctHostCount(integer $DistinctHostCount) 设置<p>独立主机名数</p>
 * @method float getLoginFailedPercentage() 获取<p>登录失败率（固定 2 位小数）</p>
 * @method void setLoginFailedPercentage(float $LoginFailedPercentage) 设置<p>登录失败率（固定 2 位小数）</p>
 * @method float getLoginSuccessPercentage() 获取<p>登录成功率（固定 2 位小数）</p>
 * @method void setLoginSuccessPercentage(float $LoginSuccessPercentage) 设置<p>登录成功率（固定 2 位小数）</p>
 * @method string getLastLoginSuccessTimeUtc() 获取<p>最后一次登录成功时间（UTC，YYYY-MM-DD HH:mm:ss.fff），无成功登录返回空字符串</p>
 * @method void setLastLoginSuccessTimeUtc(string $LastLoginSuccessTimeUtc) 设置<p>最后一次登录成功时间（UTC，YYYY-MM-DD HH:mm:ss.fff），无成功登录返回空字符串</p>
 * @method string getLastLoginSuccessTimeLocal() 获取<p>最后一次登录成功时间（北京时间，YYYY-MM-DD HH:mm:ss.fff），无成功登录返回空字符串</p>
 * @method void setLastLoginSuccessTimeLocal(string $LastLoginSuccessTimeLocal) 设置<p>最后一次登录成功时间（北京时间，YYYY-MM-DD HH:mm:ss.fff），无成功登录返回空字符串</p>
 */
class LoginEventPerLogin extends AbstractModel
{
    /**
     * @var string <p>账号名</p>
     */
    public $LoginName;

    /**
     * @var integer <p>登录失败次数</p>
     */
    public $LoginFailedCount;

    /**
     * @var integer <p>登录成功次数</p>
     */
    public $LoginSuccessCount;

    /**
     * @var integer <p>登录总次数</p>
     */
    public $LoginCount;

    /**
     * @var integer <p>登出次数</p>
     */
    public $LogoutCount;

    /**
     * @var integer <p>独立来源 IP 数</p>
     */
    public $DistinctIpCount;

    /**
     * @var integer <p>独立主机名数</p>
     */
    public $DistinctHostCount;

    /**
     * @var float <p>登录失败率（固定 2 位小数）</p>
     */
    public $LoginFailedPercentage;

    /**
     * @var float <p>登录成功率（固定 2 位小数）</p>
     */
    public $LoginSuccessPercentage;

    /**
     * @var string <p>最后一次登录成功时间（UTC，YYYY-MM-DD HH:mm:ss.fff），无成功登录返回空字符串</p>
     */
    public $LastLoginSuccessTimeUtc;

    /**
     * @var string <p>最后一次登录成功时间（北京时间，YYYY-MM-DD HH:mm:ss.fff），无成功登录返回空字符串</p>
     */
    public $LastLoginSuccessTimeLocal;

    /**
     * @param string $LoginName <p>账号名</p>
     * @param integer $LoginFailedCount <p>登录失败次数</p>
     * @param integer $LoginSuccessCount <p>登录成功次数</p>
     * @param integer $LoginCount <p>登录总次数</p>
     * @param integer $LogoutCount <p>登出次数</p>
     * @param integer $DistinctIpCount <p>独立来源 IP 数</p>
     * @param integer $DistinctHostCount <p>独立主机名数</p>
     * @param float $LoginFailedPercentage <p>登录失败率（固定 2 位小数）</p>
     * @param float $LoginSuccessPercentage <p>登录成功率（固定 2 位小数）</p>
     * @param string $LastLoginSuccessTimeUtc <p>最后一次登录成功时间（UTC，YYYY-MM-DD HH:mm:ss.fff），无成功登录返回空字符串</p>
     * @param string $LastLoginSuccessTimeLocal <p>最后一次登录成功时间（北京时间，YYYY-MM-DD HH:mm:ss.fff），无成功登录返回空字符串</p>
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

        if (array_key_exists("LoginFailedCount",$param) and $param["LoginFailedCount"] !== null) {
            $this->LoginFailedCount = $param["LoginFailedCount"];
        }

        if (array_key_exists("LoginSuccessCount",$param) and $param["LoginSuccessCount"] !== null) {
            $this->LoginSuccessCount = $param["LoginSuccessCount"];
        }

        if (array_key_exists("LoginCount",$param) and $param["LoginCount"] !== null) {
            $this->LoginCount = $param["LoginCount"];
        }

        if (array_key_exists("LogoutCount",$param) and $param["LogoutCount"] !== null) {
            $this->LogoutCount = $param["LogoutCount"];
        }

        if (array_key_exists("DistinctIpCount",$param) and $param["DistinctIpCount"] !== null) {
            $this->DistinctIpCount = $param["DistinctIpCount"];
        }

        if (array_key_exists("DistinctHostCount",$param) and $param["DistinctHostCount"] !== null) {
            $this->DistinctHostCount = $param["DistinctHostCount"];
        }

        if (array_key_exists("LoginFailedPercentage",$param) and $param["LoginFailedPercentage"] !== null) {
            $this->LoginFailedPercentage = $param["LoginFailedPercentage"];
        }

        if (array_key_exists("LoginSuccessPercentage",$param) and $param["LoginSuccessPercentage"] !== null) {
            $this->LoginSuccessPercentage = $param["LoginSuccessPercentage"];
        }

        if (array_key_exists("LastLoginSuccessTimeUtc",$param) and $param["LastLoginSuccessTimeUtc"] !== null) {
            $this->LastLoginSuccessTimeUtc = $param["LastLoginSuccessTimeUtc"];
        }

        if (array_key_exists("LastLoginSuccessTimeLocal",$param) and $param["LastLoginSuccessTimeLocal"] !== null) {
            $this->LastLoginSuccessTimeLocal = $param["LastLoginSuccessTimeLocal"];
        }
    }
}
