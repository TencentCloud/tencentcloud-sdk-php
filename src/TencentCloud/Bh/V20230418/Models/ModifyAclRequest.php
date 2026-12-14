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
 * ModifyAcl请求参数结构体
 *
 * @method string getName() 获取<p>访问权限名称，最大32字符，不能包含空白字符</p>
 * @method void setName(string $Name) 设置<p>访问权限名称，最大32字符，不能包含空白字符</p>
 * @method boolean getAllowDiskRedirect() 获取<p>是否开启磁盘映射</p>
 * @method void setAllowDiskRedirect(boolean $AllowDiskRedirect) 设置<p>是否开启磁盘映射</p>
 * @method boolean getAllowAnyAccount() 获取<p>是否允许任意账号登录</p>
 * @method void setAllowAnyAccount(boolean $AllowAnyAccount) 设置<p>是否允许任意账号登录</p>
 * @method integer getId() 获取<p>访问权限ID</p>
 * @method void setId(integer $Id) 设置<p>访问权限ID</p>
 * @method boolean getAllowClipFileUp() 获取<p>是否开启剪贴板文件上行，不传时默认为false</p>
 * @method void setAllowClipFileUp(boolean $AllowClipFileUp) 设置<p>是否开启剪贴板文件上行，不传时默认为false</p>
 * @method boolean getAllowClipFileDown() 获取<p>是否开启剪贴板文件下行，不传时默认为false</p>
 * @method void setAllowClipFileDown(boolean $AllowClipFileDown) 设置<p>是否开启剪贴板文件下行，不传时默认为false</p>
 * @method boolean getAllowClipTextUp() 获取<p>是否开启剪贴板文本（含图片）上行，不传时默认为false</p>
 * @method void setAllowClipTextUp(boolean $AllowClipTextUp) 设置<p>是否开启剪贴板文本（含图片）上行，不传时默认为false</p>
 * @method boolean getAllowClipTextDown() 获取<p>是否开启剪贴板文本（含图片）下行，不传时默认为false</p>
 * @method void setAllowClipTextDown(boolean $AllowClipTextDown) 设置<p>是否开启剪贴板文本（含图片）下行，不传时默认为false</p>
 * @method boolean getAllowFileUp() 获取<p>是否开启文件传输上传，不传时默认为false</p>
 * @method void setAllowFileUp(boolean $AllowFileUp) 设置<p>是否开启文件传输上传，不传时默认为false</p>
 * @method integer getMaxFileUpSize() 获取<p>文件传输上传大小限制（预留参数，目前暂未使用），不传时默认为0</p><p>单位：Byte</p>
 * @method void setMaxFileUpSize(integer $MaxFileUpSize) 设置<p>文件传输上传大小限制（预留参数，目前暂未使用），不传时默认为0</p><p>单位：Byte</p>
 * @method boolean getAllowFileDown() 获取<p>是否开启文件传输下载，不传时默认为false</p>
 * @method void setAllowFileDown(boolean $AllowFileDown) 设置<p>是否开启文件传输下载，不传时默认为false</p>
 * @method integer getMaxFileDownSize() 获取<p>文件传输下载大小限制（预留参数，目前暂未使用），不传时默认为0</p><p>单位：Byte</p>
 * @method void setMaxFileDownSize(integer $MaxFileDownSize) 设置<p>文件传输下载大小限制（预留参数，目前暂未使用），不传时默认为0</p><p>单位：Byte</p>
 * @method array getUserIdSet() 获取<p>关联的用户ID</p>
 * @method void setUserIdSet(array $UserIdSet) 设置<p>关联的用户ID</p>
 * @method array getUserGroupIdSet() 获取<p>关联的用户组ID</p>
 * @method void setUserGroupIdSet(array $UserGroupIdSet) 设置<p>关联的用户组ID</p>
 * @method array getDeviceIdSet() 获取<p>关联的资产ID</p>
 * @method void setDeviceIdSet(array $DeviceIdSet) 设置<p>关联的资产ID</p>
 * @method array getAppAssetIdSet() 获取<p>关联的应用资产ID集合，不传时表示不选择任何应用资产</p>
 * @method void setAppAssetIdSet(array $AppAssetIdSet) 设置<p>关联的应用资产ID集合，不传时表示不选择任何应用资产</p>
 * @method array getDeviceGroupIdSet() 获取<p>关联的资产组ID，不传时表示不选择任何资产组</p>
 * @method void setDeviceGroupIdSet(array $DeviceGroupIdSet) 设置<p>关联的资产组ID，不传时表示不选择任何资产组</p>
 * @method array getAccountSet() 获取<p>关联的资产账号，不传时表示不选择任何资产账号</p>
 * @method void setAccountSet(array $AccountSet) 设置<p>关联的资产账号，不传时表示不选择任何资产账号</p>
 * @method array getCmdTemplateIdSet() 获取<p>关联的高危命令模板ID，不传时表示不选择任何模板</p>
 * @method void setCmdTemplateIdSet(array $CmdTemplateIdSet) 设置<p>关联的高危命令模板ID，不传时表示不选择任何模板</p>
 * @method array getACTemplateIdSet() 获取<p>关联高危DB模板ID，不传时表示不选择任何模板</p>
 * @method void setACTemplateIdSet(array $ACTemplateIdSet) 设置<p>关联高危DB模板ID，不传时表示不选择任何模板</p>
 * @method boolean getAllowDiskFileUp() 获取<p>是否开启 RDP 磁盘映射文件上传，不传时默认为false</p>
 * @method void setAllowDiskFileUp(boolean $AllowDiskFileUp) 设置<p>是否开启 RDP 磁盘映射文件上传，不传时默认为false</p>
 * @method boolean getAllowDiskFileDown() 获取<p>是否开启 RDP 磁盘映射文件下载，不传时默认为false</p>
 * @method void setAllowDiskFileDown(boolean $AllowDiskFileDown) 设置<p>是否开启 RDP 磁盘映射文件下载，不传时默认为false</p>
 * @method boolean getAllowShellFileUp() 获取<p>是否开启rz sz文件上传，不传时默认为false</p>
 * @method void setAllowShellFileUp(boolean $AllowShellFileUp) 设置<p>是否开启rz sz文件上传，不传时默认为false</p>
 * @method boolean getAllowShellFileDown() 获取<p>是否开启rz sz文件下载，不传时默认为false</p>
 * @method void setAllowShellFileDown(boolean $AllowShellFileDown) 设置<p>是否开启rz sz文件下载，不传时默认为false</p>
 * @method boolean getAllowFileDel() 获取<p>是否开启 SFTP 文件删除，不传时默认为false</p>
 * @method void setAllowFileDel(boolean $AllowFileDel) 设置<p>是否开启 SFTP 文件删除，不传时默认为false</p>
 * @method string getValidateFrom() 获取<p>访问权限生效时间，如:&quot;2021-09-22T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
 * @method void setValidateFrom(string $ValidateFrom) 设置<p>访问权限生效时间，如:&quot;2021-09-22T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
 * @method string getValidateTo() 获取<p>访问权限失效时间，如:&quot;2021-09-23T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
 * @method void setValidateTo(string $ValidateTo) 设置<p>访问权限失效时间，如:&quot;2021-09-23T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
 * @method string getDepartmentId() 获取<p>权限所属部门的ID，如：1.2.3</p>
 * @method void setDepartmentId(string $DepartmentId) 设置<p>权限所属部门的ID，如：1.2.3</p>
 * @method boolean getAllowAccessCredential() 获取<p>是否允许使用访问串，不传时默认为true</p>
 * @method void setAllowAccessCredential(boolean $AllowAccessCredential) 设置<p>是否允许使用访问串，不传时默认为true</p>
 * @method boolean getAllowKeyboardLogger() 获取<p>是否允许键盘记录，不传时默认为false</p>
 * @method void setAllowKeyboardLogger(boolean $AllowKeyboardLogger) 设置<p>是否允许键盘记录，不传时默认为false</p>
 * @method integer getMaxAccessCredentialDuration() 获取<p>访问串有效期最大时长，秒数，允许使用访问串时需大于0且必须为86400整数倍，不传时默认为9999天对应的秒数</p>
 * @method void setMaxAccessCredentialDuration(integer $MaxAccessCredentialDuration) 设置<p>访问串有效期最大时长，秒数，允许使用访问串时需大于0且必须为86400整数倍，不传时默认为9999天对应的秒数</p>
 */
class ModifyAclRequest extends AbstractModel
{
    /**
     * @var string <p>访问权限名称，最大32字符，不能包含空白字符</p>
     */
    public $Name;

    /**
     * @var boolean <p>是否开启磁盘映射</p>
     */
    public $AllowDiskRedirect;

    /**
     * @var boolean <p>是否允许任意账号登录</p>
     */
    public $AllowAnyAccount;

    /**
     * @var integer <p>访问权限ID</p>
     */
    public $Id;

    /**
     * @var boolean <p>是否开启剪贴板文件上行，不传时默认为false</p>
     */
    public $AllowClipFileUp;

    /**
     * @var boolean <p>是否开启剪贴板文件下行，不传时默认为false</p>
     */
    public $AllowClipFileDown;

    /**
     * @var boolean <p>是否开启剪贴板文本（含图片）上行，不传时默认为false</p>
     */
    public $AllowClipTextUp;

    /**
     * @var boolean <p>是否开启剪贴板文本（含图片）下行，不传时默认为false</p>
     */
    public $AllowClipTextDown;

    /**
     * @var boolean <p>是否开启文件传输上传，不传时默认为false</p>
     */
    public $AllowFileUp;

    /**
     * @var integer <p>文件传输上传大小限制（预留参数，目前暂未使用），不传时默认为0</p><p>单位：Byte</p>
     */
    public $MaxFileUpSize;

    /**
     * @var boolean <p>是否开启文件传输下载，不传时默认为false</p>
     */
    public $AllowFileDown;

    /**
     * @var integer <p>文件传输下载大小限制（预留参数，目前暂未使用），不传时默认为0</p><p>单位：Byte</p>
     */
    public $MaxFileDownSize;

    /**
     * @var array <p>关联的用户ID</p>
     */
    public $UserIdSet;

    /**
     * @var array <p>关联的用户组ID</p>
     */
    public $UserGroupIdSet;

    /**
     * @var array <p>关联的资产ID</p>
     */
    public $DeviceIdSet;

    /**
     * @var array <p>关联的应用资产ID集合，不传时表示不选择任何应用资产</p>
     */
    public $AppAssetIdSet;

    /**
     * @var array <p>关联的资产组ID，不传时表示不选择任何资产组</p>
     */
    public $DeviceGroupIdSet;

    /**
     * @var array <p>关联的资产账号，不传时表示不选择任何资产账号</p>
     */
    public $AccountSet;

    /**
     * @var array <p>关联的高危命令模板ID，不传时表示不选择任何模板</p>
     */
    public $CmdTemplateIdSet;

    /**
     * @var array <p>关联高危DB模板ID，不传时表示不选择任何模板</p>
     */
    public $ACTemplateIdSet;

    /**
     * @var boolean <p>是否开启 RDP 磁盘映射文件上传，不传时默认为false</p>
     */
    public $AllowDiskFileUp;

    /**
     * @var boolean <p>是否开启 RDP 磁盘映射文件下载，不传时默认为false</p>
     */
    public $AllowDiskFileDown;

    /**
     * @var boolean <p>是否开启rz sz文件上传，不传时默认为false</p>
     */
    public $AllowShellFileUp;

    /**
     * @var boolean <p>是否开启rz sz文件下载，不传时默认为false</p>
     */
    public $AllowShellFileDown;

    /**
     * @var boolean <p>是否开启 SFTP 文件删除，不传时默认为false</p>
     */
    public $AllowFileDel;

    /**
     * @var string <p>访问权限生效时间，如:&quot;2021-09-22T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
     */
    public $ValidateFrom;

    /**
     * @var string <p>访问权限失效时间，如:&quot;2021-09-23T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
     */
    public $ValidateTo;

    /**
     * @var string <p>权限所属部门的ID，如：1.2.3</p>
     */
    public $DepartmentId;

    /**
     * @var boolean <p>是否允许使用访问串，不传时默认为true</p>
     */
    public $AllowAccessCredential;

    /**
     * @var boolean <p>是否允许键盘记录，不传时默认为false</p>
     */
    public $AllowKeyboardLogger;

    /**
     * @var integer <p>访问串有效期最大时长，秒数，允许使用访问串时需大于0且必须为86400整数倍，不传时默认为9999天对应的秒数</p>
     */
    public $MaxAccessCredentialDuration;

    /**
     * @param string $Name <p>访问权限名称，最大32字符，不能包含空白字符</p>
     * @param boolean $AllowDiskRedirect <p>是否开启磁盘映射</p>
     * @param boolean $AllowAnyAccount <p>是否允许任意账号登录</p>
     * @param integer $Id <p>访问权限ID</p>
     * @param boolean $AllowClipFileUp <p>是否开启剪贴板文件上行，不传时默认为false</p>
     * @param boolean $AllowClipFileDown <p>是否开启剪贴板文件下行，不传时默认为false</p>
     * @param boolean $AllowClipTextUp <p>是否开启剪贴板文本（含图片）上行，不传时默认为false</p>
     * @param boolean $AllowClipTextDown <p>是否开启剪贴板文本（含图片）下行，不传时默认为false</p>
     * @param boolean $AllowFileUp <p>是否开启文件传输上传，不传时默认为false</p>
     * @param integer $MaxFileUpSize <p>文件传输上传大小限制（预留参数，目前暂未使用），不传时默认为0</p><p>单位：Byte</p>
     * @param boolean $AllowFileDown <p>是否开启文件传输下载，不传时默认为false</p>
     * @param integer $MaxFileDownSize <p>文件传输下载大小限制（预留参数，目前暂未使用），不传时默认为0</p><p>单位：Byte</p>
     * @param array $UserIdSet <p>关联的用户ID</p>
     * @param array $UserGroupIdSet <p>关联的用户组ID</p>
     * @param array $DeviceIdSet <p>关联的资产ID</p>
     * @param array $AppAssetIdSet <p>关联的应用资产ID集合，不传时表示不选择任何应用资产</p>
     * @param array $DeviceGroupIdSet <p>关联的资产组ID，不传时表示不选择任何资产组</p>
     * @param array $AccountSet <p>关联的资产账号，不传时表示不选择任何资产账号</p>
     * @param array $CmdTemplateIdSet <p>关联的高危命令模板ID，不传时表示不选择任何模板</p>
     * @param array $ACTemplateIdSet <p>关联高危DB模板ID，不传时表示不选择任何模板</p>
     * @param boolean $AllowDiskFileUp <p>是否开启 RDP 磁盘映射文件上传，不传时默认为false</p>
     * @param boolean $AllowDiskFileDown <p>是否开启 RDP 磁盘映射文件下载，不传时默认为false</p>
     * @param boolean $AllowShellFileUp <p>是否开启rz sz文件上传，不传时默认为false</p>
     * @param boolean $AllowShellFileDown <p>是否开启rz sz文件下载，不传时默认为false</p>
     * @param boolean $AllowFileDel <p>是否开启 SFTP 文件删除，不传时默认为false</p>
     * @param string $ValidateFrom <p>访问权限生效时间，如:&quot;2021-09-22T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
     * @param string $ValidateTo <p>访问权限失效时间，如:&quot;2021-09-23T00:00:00+00:00&quot;<br>生效、失效时间不填则访问权限长期有效</p>
     * @param string $DepartmentId <p>权限所属部门的ID，如：1.2.3</p>
     * @param boolean $AllowAccessCredential <p>是否允许使用访问串，不传时默认为true</p>
     * @param boolean $AllowKeyboardLogger <p>是否允许键盘记录，不传时默认为false</p>
     * @param integer $MaxAccessCredentialDuration <p>访问串有效期最大时长，秒数，允许使用访问串时需大于0且必须为86400整数倍，不传时默认为9999天对应的秒数</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("AllowDiskRedirect",$param) and $param["AllowDiskRedirect"] !== null) {
            $this->AllowDiskRedirect = $param["AllowDiskRedirect"];
        }

        if (array_key_exists("AllowAnyAccount",$param) and $param["AllowAnyAccount"] !== null) {
            $this->AllowAnyAccount = $param["AllowAnyAccount"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("AllowClipFileUp",$param) and $param["AllowClipFileUp"] !== null) {
            $this->AllowClipFileUp = $param["AllowClipFileUp"];
        }

        if (array_key_exists("AllowClipFileDown",$param) and $param["AllowClipFileDown"] !== null) {
            $this->AllowClipFileDown = $param["AllowClipFileDown"];
        }

        if (array_key_exists("AllowClipTextUp",$param) and $param["AllowClipTextUp"] !== null) {
            $this->AllowClipTextUp = $param["AllowClipTextUp"];
        }

        if (array_key_exists("AllowClipTextDown",$param) and $param["AllowClipTextDown"] !== null) {
            $this->AllowClipTextDown = $param["AllowClipTextDown"];
        }

        if (array_key_exists("AllowFileUp",$param) and $param["AllowFileUp"] !== null) {
            $this->AllowFileUp = $param["AllowFileUp"];
        }

        if (array_key_exists("MaxFileUpSize",$param) and $param["MaxFileUpSize"] !== null) {
            $this->MaxFileUpSize = $param["MaxFileUpSize"];
        }

        if (array_key_exists("AllowFileDown",$param) and $param["AllowFileDown"] !== null) {
            $this->AllowFileDown = $param["AllowFileDown"];
        }

        if (array_key_exists("MaxFileDownSize",$param) and $param["MaxFileDownSize"] !== null) {
            $this->MaxFileDownSize = $param["MaxFileDownSize"];
        }

        if (array_key_exists("UserIdSet",$param) and $param["UserIdSet"] !== null) {
            $this->UserIdSet = $param["UserIdSet"];
        }

        if (array_key_exists("UserGroupIdSet",$param) and $param["UserGroupIdSet"] !== null) {
            $this->UserGroupIdSet = $param["UserGroupIdSet"];
        }

        if (array_key_exists("DeviceIdSet",$param) and $param["DeviceIdSet"] !== null) {
            $this->DeviceIdSet = $param["DeviceIdSet"];
        }

        if (array_key_exists("AppAssetIdSet",$param) and $param["AppAssetIdSet"] !== null) {
            $this->AppAssetIdSet = $param["AppAssetIdSet"];
        }

        if (array_key_exists("DeviceGroupIdSet",$param) and $param["DeviceGroupIdSet"] !== null) {
            $this->DeviceGroupIdSet = $param["DeviceGroupIdSet"];
        }

        if (array_key_exists("AccountSet",$param) and $param["AccountSet"] !== null) {
            $this->AccountSet = $param["AccountSet"];
        }

        if (array_key_exists("CmdTemplateIdSet",$param) and $param["CmdTemplateIdSet"] !== null) {
            $this->CmdTemplateIdSet = $param["CmdTemplateIdSet"];
        }

        if (array_key_exists("ACTemplateIdSet",$param) and $param["ACTemplateIdSet"] !== null) {
            $this->ACTemplateIdSet = $param["ACTemplateIdSet"];
        }

        if (array_key_exists("AllowDiskFileUp",$param) and $param["AllowDiskFileUp"] !== null) {
            $this->AllowDiskFileUp = $param["AllowDiskFileUp"];
        }

        if (array_key_exists("AllowDiskFileDown",$param) and $param["AllowDiskFileDown"] !== null) {
            $this->AllowDiskFileDown = $param["AllowDiskFileDown"];
        }

        if (array_key_exists("AllowShellFileUp",$param) and $param["AllowShellFileUp"] !== null) {
            $this->AllowShellFileUp = $param["AllowShellFileUp"];
        }

        if (array_key_exists("AllowShellFileDown",$param) and $param["AllowShellFileDown"] !== null) {
            $this->AllowShellFileDown = $param["AllowShellFileDown"];
        }

        if (array_key_exists("AllowFileDel",$param) and $param["AllowFileDel"] !== null) {
            $this->AllowFileDel = $param["AllowFileDel"];
        }

        if (array_key_exists("ValidateFrom",$param) and $param["ValidateFrom"] !== null) {
            $this->ValidateFrom = $param["ValidateFrom"];
        }

        if (array_key_exists("ValidateTo",$param) and $param["ValidateTo"] !== null) {
            $this->ValidateTo = $param["ValidateTo"];
        }

        if (array_key_exists("DepartmentId",$param) and $param["DepartmentId"] !== null) {
            $this->DepartmentId = $param["DepartmentId"];
        }

        if (array_key_exists("AllowAccessCredential",$param) and $param["AllowAccessCredential"] !== null) {
            $this->AllowAccessCredential = $param["AllowAccessCredential"];
        }

        if (array_key_exists("AllowKeyboardLogger",$param) and $param["AllowKeyboardLogger"] !== null) {
            $this->AllowKeyboardLogger = $param["AllowKeyboardLogger"];
        }

        if (array_key_exists("MaxAccessCredentialDuration",$param) and $param["MaxAccessCredentialDuration"] !== null) {
            $this->MaxAccessCredentialDuration = $param["MaxAccessCredentialDuration"];
        }
    }
}
