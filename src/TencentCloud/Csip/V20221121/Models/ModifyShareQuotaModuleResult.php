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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 单模块处理结果
 *
 * @method string getModule() 获取计费模块
枚举值：
AKSK：云API异常监测
DNS：DNS威胁监测
SDL：日志分析
DSPM：数据安全态势管理
CSPM：云安全态势管理
CWP：主机安全
IMAGE_SCAN：容器镜像扫描
CONTAINER：容器安全
NET_SCAN：网络漏洞扫描
 * @method void setModule(string $Module) 设置计费模块
枚举值：
AKSK：云API异常监测
DNS：DNS威胁监测
SDL：日志分析
DSPM：数据安全态势管理
CSPM：云安全态势管理
CWP：主机安全
IMAGE_SCAN：容器镜像扫描
CONTAINER：容器安全
NET_SCAN：网络漏洞扫描
 * @method boolean getStatus() 获取该模块是否写入成功。true 表示成功，false 表示失败，失败原因见 Msg。
 * @method void setStatus(boolean $Status) 设置该模块是否写入成功。true 表示成功，false 表示失败，失败原因见 Msg。
 * @method string getMsg() 获取模块级结果说明。写入成功为 success；传入账号被全部剔除时为 all shared appids skipped；失败时为失败原因（如 no active order）。
 * @method void setMsg(string $Msg) 设置模块级结果说明。写入成功为 success；传入账号被全部剔除时为 all shared appids skipped；失败时为失败原因（如 no active order）。
 * @method array getSuccessAppIDList() 获取该模块实际写入共享的账号 AppID 列表（已剔除冲突账号）。最多为组织成员数，不支持重复；模块失败时为空数组。
 * @method void setSuccessAppIDList(array $SuccessAppIDList) 设置该模块实际写入共享的账号 AppID 列表（已剔除冲突账号）。最多为组织成员数，不支持重复；模块失败时为空数组。
 * @method array getSkippedAppIDList() 获取该模块被剔除的账号及原因列表。最多为组织成员数；无剔除时为空数组。
 * @method void setSkippedAppIDList(array $SkippedAppIDList) 设置该模块被剔除的账号及原因列表。最多为组织成员数；无剔除时为空数组。
 */
class ModifyShareQuotaModuleResult extends AbstractModel
{
    /**
     * @var string 计费模块
枚举值：
AKSK：云API异常监测
DNS：DNS威胁监测
SDL：日志分析
DSPM：数据安全态势管理
CSPM：云安全态势管理
CWP：主机安全
IMAGE_SCAN：容器镜像扫描
CONTAINER：容器安全
NET_SCAN：网络漏洞扫描
     */
    public $Module;

    /**
     * @var boolean 该模块是否写入成功。true 表示成功，false 表示失败，失败原因见 Msg。
     */
    public $Status;

    /**
     * @var string 模块级结果说明。写入成功为 success；传入账号被全部剔除时为 all shared appids skipped；失败时为失败原因（如 no active order）。
     */
    public $Msg;

    /**
     * @var array 该模块实际写入共享的账号 AppID 列表（已剔除冲突账号）。最多为组织成员数，不支持重复；模块失败时为空数组。
     */
    public $SuccessAppIDList;

    /**
     * @var array 该模块被剔除的账号及原因列表。最多为组织成员数；无剔除时为空数组。
     */
    public $SkippedAppIDList;

    /**
     * @param string $Module 计费模块
枚举值：
AKSK：云API异常监测
DNS：DNS威胁监测
SDL：日志分析
DSPM：数据安全态势管理
CSPM：云安全态势管理
CWP：主机安全
IMAGE_SCAN：容器镜像扫描
CONTAINER：容器安全
NET_SCAN：网络漏洞扫描
     * @param boolean $Status 该模块是否写入成功。true 表示成功，false 表示失败，失败原因见 Msg。
     * @param string $Msg 模块级结果说明。写入成功为 success；传入账号被全部剔除时为 all shared appids skipped；失败时为失败原因（如 no active order）。
     * @param array $SuccessAppIDList 该模块实际写入共享的账号 AppID 列表（已剔除冲突账号）。最多为组织成员数，不支持重复；模块失败时为空数组。
     * @param array $SkippedAppIDList 该模块被剔除的账号及原因列表。最多为组织成员数；无剔除时为空数组。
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
        if (array_key_exists("Module",$param) and $param["Module"] !== null) {
            $this->Module = $param["Module"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Msg",$param) and $param["Msg"] !== null) {
            $this->Msg = $param["Msg"];
        }

        if (array_key_exists("SuccessAppIDList",$param) and $param["SuccessAppIDList"] !== null) {
            $this->SuccessAppIDList = $param["SuccessAppIDList"];
        }

        if (array_key_exists("SkippedAppIDList",$param) and $param["SkippedAppIDList"] !== null) {
            $this->SkippedAppIDList = [];
            foreach ($param["SkippedAppIDList"] as $key => $value){
                $obj = new SkippedAppInfo();
                $obj->deserialize($value);
                array_push($this->SkippedAppIDList, $obj);
            }
        }
    }
}
