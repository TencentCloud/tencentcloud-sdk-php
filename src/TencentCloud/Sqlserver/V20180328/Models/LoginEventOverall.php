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
 * 账号登录事件整体概览（通常 1 行，不受分页影响）
 *
 * @method string getLoginName() 获取<p>账号名，ALL 表示全部账号聚合</p>
 * @method void setLoginName(string $LoginName) 设置<p>账号名，ALL 表示全部账号聚合</p>
 * @method integer getLoginFailedCount() 获取<p>登录失败次数（LGIF）</p>
 * @method void setLoginFailedCount(integer $LoginFailedCount) 设置<p>登录失败次数（LGIF）</p>
 * @method integer getLoginSuccessCount() 获取<p>登录成功次数（LGIS）</p>
 * @method void setLoginSuccessCount(integer $LoginSuccessCount) 设置<p>登录成功次数（LGIS）</p>
 * @method integer getLoginCount() 获取<p>登录总次数（LGIF + LGIS）</p>
 * @method void setLoginCount(integer $LoginCount) 设置<p>登录总次数（LGIF + LGIS）</p>
 * @method integer getLogoutCount() 获取<p>登出次数（LGO）</p>
 * @method void setLogoutCount(integer $LogoutCount) 设置<p>登出次数（LGO）</p>
 * @method float getLoginFailedPercentage() 获取<p>登录失败率（固定 2 位小数，如 12.34）</p>
 * @method void setLoginFailedPercentage(float $LoginFailedPercentage) 设置<p>登录失败率（固定 2 位小数，如 12.34）</p>
 * @method float getLoginSuccessPercentage() 获取<p>登录成功率（固定 2 位小数，如 87.66）</p>
 * @method void setLoginSuccessPercentage(float $LoginSuccessPercentage) 设置<p>登录成功率（固定 2 位小数，如 87.66）</p>
 * @method integer getDistinctIpCount() 获取<p>独立来源 IP 数</p>
 * @method void setDistinctIpCount(integer $DistinctIpCount) 设置<p>独立来源 IP 数</p>
 * @method integer getDistinctHostCount() 获取<p>独立主机名数</p>
 * @method void setDistinctHostCount(integer $DistinctHostCount) 设置<p>独立主机名数</p>
 */
class LoginEventOverall extends AbstractModel
{
    /**
     * @var string <p>账号名，ALL 表示全部账号聚合</p>
     */
    public $LoginName;

    /**
     * @var integer <p>登录失败次数（LGIF）</p>
     */
    public $LoginFailedCount;

    /**
     * @var integer <p>登录成功次数（LGIS）</p>
     */
    public $LoginSuccessCount;

    /**
     * @var integer <p>登录总次数（LGIF + LGIS）</p>
     */
    public $LoginCount;

    /**
     * @var integer <p>登出次数（LGO）</p>
     */
    public $LogoutCount;

    /**
     * @var float <p>登录失败率（固定 2 位小数，如 12.34）</p>
     */
    public $LoginFailedPercentage;

    /**
     * @var float <p>登录成功率（固定 2 位小数，如 87.66）</p>
     */
    public $LoginSuccessPercentage;

    /**
     * @var integer <p>独立来源 IP 数</p>
     */
    public $DistinctIpCount;

    /**
     * @var integer <p>独立主机名数</p>
     */
    public $DistinctHostCount;

    /**
     * @param string $LoginName <p>账号名，ALL 表示全部账号聚合</p>
     * @param integer $LoginFailedCount <p>登录失败次数（LGIF）</p>
     * @param integer $LoginSuccessCount <p>登录成功次数（LGIS）</p>
     * @param integer $LoginCount <p>登录总次数（LGIF + LGIS）</p>
     * @param integer $LogoutCount <p>登出次数（LGO）</p>
     * @param float $LoginFailedPercentage <p>登录失败率（固定 2 位小数，如 12.34）</p>
     * @param float $LoginSuccessPercentage <p>登录成功率（固定 2 位小数，如 87.66）</p>
     * @param integer $DistinctIpCount <p>独立来源 IP 数</p>
     * @param integer $DistinctHostCount <p>独立主机名数</p>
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

        if (array_key_exists("LoginFailedPercentage",$param) and $param["LoginFailedPercentage"] !== null) {
            $this->LoginFailedPercentage = $param["LoginFailedPercentage"];
        }

        if (array_key_exists("LoginSuccessPercentage",$param) and $param["LoginSuccessPercentage"] !== null) {
            $this->LoginSuccessPercentage = $param["LoginSuccessPercentage"];
        }

        if (array_key_exists("DistinctIpCount",$param) and $param["DistinctIpCount"] !== null) {
            $this->DistinctIpCount = $param["DistinctIpCount"];
        }

        if (array_key_exists("DistinctHostCount",$param) and $param["DistinctHostCount"] !== null) {
            $this->DistinctHostCount = $param["DistinctHostCount"];
        }
    }
}
