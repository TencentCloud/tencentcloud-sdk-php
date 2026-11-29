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
namespace TencentCloud\Mna\V20210119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 分组的基本信息
 *
 * @method string getGroupId() 获取<p>分组ID</p>
 * @method void setGroupId(string $GroupId) 设置<p>分组ID</p>
 * @method string getGroupName() 获取<p>分组名</p>
 * @method void setGroupName(string $GroupName) 设置<p>分组名</p>
 * @method string getCreateTime() 获取<p>分组创建的时间，单位：ms</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>分组创建的时间，单位：ms</p>
 * @method string getUpdateTime() 获取<p>分组更新的时间，单位：ms</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>分组更新的时间，单位：ms</p>
 * @method string getDescription() 获取<p>分组描述</p>
 * @method void setDescription(string $Description) 设置<p>分组描述</p>
 * @method integer getDeviceNum() 获取<p>分组中的设备数量</p>
 * @method void setDeviceNum(integer $DeviceNum) 设置<p>分组中的设备数量</p>
 * @method integer getAccessClustersConfigured() 获取<p>分组是否已配置可接入集群。</p><p>枚举值：</p><ul><li>0： 未配置</li><li>1： 已配置</li></ul><p>「未配置」与「已配置为空」两种状态下 AllowedClusterIds 均为空列表，需以本字段区分</p>
 * @method void setAccessClustersConfigured(integer $AccessClustersConfigured) 设置<p>分组是否已配置可接入集群。</p><p>枚举值：</p><ul><li>0： 未配置</li><li>1： 已配置</li></ul><p>「未配置」与「已配置为空」两种状态下 AllowedClusterIds 均为空列表，需以本字段区分</p>
 * @method array getAllowedClusterIds() 获取<p>分组配置的可接入自有网关集群 ID 列表；未配置或已配置为空均返回空列表</p>
 * @method void setAllowedClusterIds(array $AllowedClusterIds) 设置<p>分组配置的可接入自有网关集群 ID 列表；未配置或已配置为空均返回空列表</p>
 */
class GroupInfo extends AbstractModel
{
    /**
     * @var string <p>分组ID</p>
     */
    public $GroupId;

    /**
     * @var string <p>分组名</p>
     */
    public $GroupName;

    /**
     * @var string <p>分组创建的时间，单位：ms</p>
     */
    public $CreateTime;

    /**
     * @var string <p>分组更新的时间，单位：ms</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>分组描述</p>
     */
    public $Description;

    /**
     * @var integer <p>分组中的设备数量</p>
     */
    public $DeviceNum;

    /**
     * @var integer <p>分组是否已配置可接入集群。</p><p>枚举值：</p><ul><li>0： 未配置</li><li>1： 已配置</li></ul><p>「未配置」与「已配置为空」两种状态下 AllowedClusterIds 均为空列表，需以本字段区分</p>
     */
    public $AccessClustersConfigured;

    /**
     * @var array <p>分组配置的可接入自有网关集群 ID 列表；未配置或已配置为空均返回空列表</p>
     */
    public $AllowedClusterIds;

    /**
     * @param string $GroupId <p>分组ID</p>
     * @param string $GroupName <p>分组名</p>
     * @param string $CreateTime <p>分组创建的时间，单位：ms</p>
     * @param string $UpdateTime <p>分组更新的时间，单位：ms</p>
     * @param string $Description <p>分组描述</p>
     * @param integer $DeviceNum <p>分组中的设备数量</p>
     * @param integer $AccessClustersConfigured <p>分组是否已配置可接入集群。</p><p>枚举值：</p><ul><li>0： 未配置</li><li>1： 已配置</li></ul><p>「未配置」与「已配置为空」两种状态下 AllowedClusterIds 均为空列表，需以本字段区分</p>
     * @param array $AllowedClusterIds <p>分组配置的可接入自有网关集群 ID 列表；未配置或已配置为空均返回空列表</p>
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
        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("DeviceNum",$param) and $param["DeviceNum"] !== null) {
            $this->DeviceNum = $param["DeviceNum"];
        }

        if (array_key_exists("AccessClustersConfigured",$param) and $param["AccessClustersConfigured"] !== null) {
            $this->AccessClustersConfigured = $param["AccessClustersConfigured"];
        }

        if (array_key_exists("AllowedClusterIds",$param) and $param["AllowedClusterIds"] !== null) {
            $this->AllowedClusterIds = $param["AllowedClusterIds"];
        }
    }
}
