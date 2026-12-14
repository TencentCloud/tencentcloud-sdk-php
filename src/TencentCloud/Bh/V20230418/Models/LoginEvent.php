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
namespace TencentCloud\Bh\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 登录日志
 *
 * @method string getUserName() 获取<p>用户名</p>
 * @method void setUserName(string $UserName) 设置<p>用户名</p>
 * @method string getRealName() 获取<p>姓名</p>
 * @method void setRealName(string $RealName) 设置<p>姓名</p>
 * @method string getTime() 获取<p>操作时间</p>
 * @method void setTime(string $Time) 设置<p>操作时间</p>
 * @method string getSourceIp() 获取<p>来源IP</p>
 * @method void setSourceIp(string $SourceIp) 设置<p>来源IP</p>
 * @method integer getEntry() 获取<p>登录入口：1-字符界面,2-图形界面，3-web页面, 4-API</p>
 * @method void setEntry(integer $Entry) 设置<p>登录入口：1-字符界面,2-图形界面，3-web页面, 4-API</p>
 * @method integer getResult() 获取<p>操作结果</p><p>枚举值：</p><ul><li>1： 成功</li><li>2： 失败</li><li>3： 失败（账号已锁定）</li></ul>
 * @method void setResult(integer $Result) 设置<p>操作结果</p><p>枚举值：</p><ul><li>1： 成功</li><li>2： 失败</li><li>3： 失败（账号已锁定）</li></ul>
 */
class LoginEvent extends AbstractModel
{
    /**
     * @var string <p>用户名</p>
     */
    public $UserName;

    /**
     * @var string <p>姓名</p>
     */
    public $RealName;

    /**
     * @var string <p>操作时间</p>
     */
    public $Time;

    /**
     * @var string <p>来源IP</p>
     */
    public $SourceIp;

    /**
     * @var integer <p>登录入口：1-字符界面,2-图形界面，3-web页面, 4-API</p>
     */
    public $Entry;

    /**
     * @var integer <p>操作结果</p><p>枚举值：</p><ul><li>1： 成功</li><li>2： 失败</li><li>3： 失败（账号已锁定）</li></ul>
     */
    public $Result;

    /**
     * @param string $UserName <p>用户名</p>
     * @param string $RealName <p>姓名</p>
     * @param string $Time <p>操作时间</p>
     * @param string $SourceIp <p>来源IP</p>
     * @param integer $Entry <p>登录入口：1-字符界面,2-图形界面，3-web页面, 4-API</p>
     * @param integer $Result <p>操作结果</p><p>枚举值：</p><ul><li>1： 成功</li><li>2： 失败</li><li>3： 失败（账号已锁定）</li></ul>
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
        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("RealName",$param) and $param["RealName"] !== null) {
            $this->RealName = $param["RealName"];
        }

        if (array_key_exists("Time",$param) and $param["Time"] !== null) {
            $this->Time = $param["Time"];
        }

        if (array_key_exists("SourceIp",$param) and $param["SourceIp"] !== null) {
            $this->SourceIp = $param["SourceIp"];
        }

        if (array_key_exists("Entry",$param) and $param["Entry"] !== null) {
            $this->Entry = $param["Entry"];
        }

        if (array_key_exists("Result",$param) and $param["Result"] !== null) {
            $this->Result = $param["Result"];
        }
    }
}
