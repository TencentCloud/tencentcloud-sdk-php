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
 * 本地镜像列表项
 *
 * @method integer getAppID() 获取<p>所属账号 appid。</p>
 * @method void setAppID(integer $AppID) 设置<p>所属账号 appid。</p>
 * @method string getImageId() 获取<p>镜像 ID。</p>
 * @method void setImageId(string $ImageId) 设置<p>镜像 ID。</p>
 * @method string getImageName() 获取<p>镜像名。</p>
 * @method void setImageName(string $ImageName) 设置<p>镜像名。</p>
 * @method string getImageVersion() 获取<p>镜像版本（tag），从 image_name 按 : 解析取最后一段。</p>
 * @method void setImageVersion(string $ImageVersion) 设置<p>镜像版本（tag），从 image_name 按 : 解析取最后一段。</p>
 * @method integer getContainerCount() 获取<p>关联容器数。</p>
 * @method void setContainerCount(integer $ContainerCount) 设置<p>关联容器数。</p>
 * @method integer getHostCount() 获取<p>关联主机数。</p>
 * @method void setHostCount(integer $HostCount) 设置<p>关联主机数。</p>
 * @method string getUpdateTime() 获取<p>最近同步时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>最近同步时间</p>
 * @method string getNickName() 获取<p>所属账号昵称。</p>
 * @method void setNickName(string $NickName) 设置<p>所属账号昵称。</p>
 * @method integer getImageSize() 获取<p>镜像大小</p><p>单位：字节</p>
 * @method void setImageSize(integer $ImageSize) 设置<p>镜像大小</p><p>单位：字节</p>
 */
class LocalImageListItem extends AbstractModel
{
    /**
     * @var integer <p>所属账号 appid。</p>
     */
    public $AppID;

    /**
     * @var string <p>镜像 ID。</p>
     */
    public $ImageId;

    /**
     * @var string <p>镜像名。</p>
     */
    public $ImageName;

    /**
     * @var string <p>镜像版本（tag），从 image_name 按 : 解析取最后一段。</p>
     */
    public $ImageVersion;

    /**
     * @var integer <p>关联容器数。</p>
     */
    public $ContainerCount;

    /**
     * @var integer <p>关联主机数。</p>
     */
    public $HostCount;

    /**
     * @var string <p>最近同步时间</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>所属账号昵称。</p>
     */
    public $NickName;

    /**
     * @var integer <p>镜像大小</p><p>单位：字节</p>
     */
    public $ImageSize;

    /**
     * @param integer $AppID <p>所属账号 appid。</p>
     * @param string $ImageId <p>镜像 ID。</p>
     * @param string $ImageName <p>镜像名。</p>
     * @param string $ImageVersion <p>镜像版本（tag），从 image_name 按 : 解析取最后一段。</p>
     * @param integer $ContainerCount <p>关联容器数。</p>
     * @param integer $HostCount <p>关联主机数。</p>
     * @param string $UpdateTime <p>最近同步时间</p>
     * @param string $NickName <p>所属账号昵称。</p>
     * @param integer $ImageSize <p>镜像大小</p><p>单位：字节</p>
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("ImageName",$param) and $param["ImageName"] !== null) {
            $this->ImageName = $param["ImageName"];
        }

        if (array_key_exists("ImageVersion",$param) and $param["ImageVersion"] !== null) {
            $this->ImageVersion = $param["ImageVersion"];
        }

        if (array_key_exists("ContainerCount",$param) and $param["ContainerCount"] !== null) {
            $this->ContainerCount = $param["ContainerCount"];
        }

        if (array_key_exists("HostCount",$param) and $param["HostCount"] !== null) {
            $this->HostCount = $param["HostCount"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }

        if (array_key_exists("ImageSize",$param) and $param["ImageSize"] !== null) {
            $this->ImageSize = $param["ImageSize"];
        }
    }
}
