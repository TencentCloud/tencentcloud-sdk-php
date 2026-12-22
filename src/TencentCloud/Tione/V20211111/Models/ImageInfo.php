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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 镜像描述信息
 *
 * @method string getImageType() 获取<p>镜像类型：TCR为腾讯云TCR镜像; CCR为腾讯云TCR个人版镜像，PreSet为平台预置镜像，CUSTOM为第三方自定义镜像</p>
 * @method void setImageType(string $ImageType) 设置<p>镜像类型：TCR为腾讯云TCR镜像; CCR为腾讯云TCR个人版镜像，PreSet为平台预置镜像，CUSTOM为第三方自定义镜像</p>
 * @method string getImageUrl() 获取<p>镜像地址</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>镜像地址</p>
 * @method string getRegistryRegion() 获取<p>TCR镜像对应的地域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRegistryRegion(string $RegistryRegion) 设置<p>TCR镜像对应的地域</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRegistryId() 获取<p>TCR镜像对应的实例id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRegistryId(string $RegistryId) 设置<p>TCR镜像对应的实例id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getAllowSaveAllContent() 获取<p>是否允许导出全部内容</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAllowSaveAllContent(boolean $AllowSaveAllContent) 设置<p>是否允许导出全部内容</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getImageName() 获取<p>镜像名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setImageName(string $ImageName) 设置<p>镜像名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getSupportDataPipeline() 获取<p>是否支持数据构建</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSupportDataPipeline(boolean $SupportDataPipeline) 设置<p>是否支持数据构建</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ImageSecret getImageSecret() 获取<p>镜像仓库用户名密码信息(仅当ImageType为CUSTOM第三方镜像的时候需要)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setImageSecret(ImageSecret $ImageSecret) 设置<p>镜像仓库用户名密码信息(仅当ImageType为CUSTOM第三方镜像的时候需要)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getImageId() 获取<p>镜像ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setImageId(string $ImageId) 设置<p>镜像ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class ImageInfo extends AbstractModel
{
    /**
     * @var string <p>镜像类型：TCR为腾讯云TCR镜像; CCR为腾讯云TCR个人版镜像，PreSet为平台预置镜像，CUSTOM为第三方自定义镜像</p>
     */
    public $ImageType;

    /**
     * @var string <p>镜像地址</p>
     */
    public $ImageUrl;

    /**
     * @var string <p>TCR镜像对应的地域</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RegistryRegion;

    /**
     * @var string <p>TCR镜像对应的实例id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RegistryId;

    /**
     * @var boolean <p>是否允许导出全部内容</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AllowSaveAllContent;

    /**
     * @var string <p>镜像名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ImageName;

    /**
     * @var boolean <p>是否支持数据构建</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SupportDataPipeline;

    /**
     * @var ImageSecret <p>镜像仓库用户名密码信息(仅当ImageType为CUSTOM第三方镜像的时候需要)</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ImageSecret;

    /**
     * @var string <p>镜像ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ImageId;

    /**
     * @param string $ImageType <p>镜像类型：TCR为腾讯云TCR镜像; CCR为腾讯云TCR个人版镜像，PreSet为平台预置镜像，CUSTOM为第三方自定义镜像</p>
     * @param string $ImageUrl <p>镜像地址</p>
     * @param string $RegistryRegion <p>TCR镜像对应的地域</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RegistryId <p>TCR镜像对应的实例id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $AllowSaveAllContent <p>是否允许导出全部内容</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ImageName <p>镜像名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $SupportDataPipeline <p>是否支持数据构建</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param ImageSecret $ImageSecret <p>镜像仓库用户名密码信息(仅当ImageType为CUSTOM第三方镜像的时候需要)</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ImageId <p>镜像ID</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("ImageType",$param) and $param["ImageType"] !== null) {
            $this->ImageType = $param["ImageType"];
        }

        if (array_key_exists("ImageUrl",$param) and $param["ImageUrl"] !== null) {
            $this->ImageUrl = $param["ImageUrl"];
        }

        if (array_key_exists("RegistryRegion",$param) and $param["RegistryRegion"] !== null) {
            $this->RegistryRegion = $param["RegistryRegion"];
        }

        if (array_key_exists("RegistryId",$param) and $param["RegistryId"] !== null) {
            $this->RegistryId = $param["RegistryId"];
        }

        if (array_key_exists("AllowSaveAllContent",$param) and $param["AllowSaveAllContent"] !== null) {
            $this->AllowSaveAllContent = $param["AllowSaveAllContent"];
        }

        if (array_key_exists("ImageName",$param) and $param["ImageName"] !== null) {
            $this->ImageName = $param["ImageName"];
        }

        if (array_key_exists("SupportDataPipeline",$param) and $param["SupportDataPipeline"] !== null) {
            $this->SupportDataPipeline = $param["SupportDataPipeline"];
        }

        if (array_key_exists("ImageSecret",$param) and $param["ImageSecret"] !== null) {
            $this->ImageSecret = new ImageSecret();
            $this->ImageSecret->deserialize($param["ImageSecret"]);
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }
    }
}
