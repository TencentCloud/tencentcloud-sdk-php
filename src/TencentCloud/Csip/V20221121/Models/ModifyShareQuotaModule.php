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
 * 单模块共享账号编辑项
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
 * @method array getSharedAppIDList() 获取该模块最终的共享账号 AppID 列表（全量替换）。
入参限制：需为组织内成员账号，最多为组织成员数，重复账号自动去重；不可管理账号以 NOT_MANAGED 剔除。账号可以不在本次 MemberId 所选列表内，但必须在订单账号的可管理范围内。传空数组（或省略该字段）表示关闭该模块共享。
 * @method void setSharedAppIDList(array $SharedAppIDList) 设置该模块最终的共享账号 AppID 列表（全量替换）。
入参限制：需为组织内成员账号，最多为组织成员数，重复账号自动去重；不可管理账号以 NOT_MANAGED 剔除。账号可以不在本次 MemberId 所选列表内，但必须在订单账号的可管理范围内。传空数组（或省略该字段）表示关闭该模块共享。
 */
class ModifyShareQuotaModule extends AbstractModel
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
     * @var array 该模块最终的共享账号 AppID 列表（全量替换）。
入参限制：需为组织内成员账号，最多为组织成员数，重复账号自动去重；不可管理账号以 NOT_MANAGED 剔除。账号可以不在本次 MemberId 所选列表内，但必须在订单账号的可管理范围内。传空数组（或省略该字段）表示关闭该模块共享。
     */
    public $SharedAppIDList;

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
     * @param array $SharedAppIDList 该模块最终的共享账号 AppID 列表（全量替换）。
入参限制：需为组织内成员账号，最多为组织成员数，重复账号自动去重；不可管理账号以 NOT_MANAGED 剔除。账号可以不在本次 MemberId 所选列表内，但必须在订单账号的可管理范围内。传空数组（或省略该字段）表示关闭该模块共享。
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

        if (array_key_exists("SharedAppIDList",$param) and $param["SharedAppIDList"] !== null) {
            $this->SharedAppIDList = $param["SharedAppIDList"];
        }
    }
}
